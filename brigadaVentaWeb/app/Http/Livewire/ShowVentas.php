<?php

namespace App\Http\Livewire;

use Livewire\Component;
use App\Models\Evento;
use App\Models\Venta;
use App\Models\DetalleVenta;
use App\Models\InventarioLibro;
//use App\Models\InventarioVenta;
use Darryldecode\Cart\Facades\CartFacade as Cart;
use Illuminate\Support\Facades\DB;

use Exception;
use GuzzleHttp\Promise\Create;

class ShowVentas extends Component
{

    public $subTotal,$total, $itemsQuantity, $idEvento; 
    public $ajuste = 0;
    public $descuento = 0;
    /**************** variables para el buscador***************** */
    //muestra la lista de sugerencias de la busqueda
    public $showlist = false;
    //dato a buscar
    public $search = "";
    //Almacena los datos para sugerencia
    public $results;
    //Almacena los datos a los que se hicieron click
    public $product;
    /************************************************************ */

    public function searchLibro(){
        if(!empty($this->search)){
            $this->results = InventarioLibro::orderby('titulo', 'asc')
                ->select('*')
                ->where('titulo', 'like', '%' . $this->search . '%')
                ->get();
            $this->showlist = true;    
        }else{
            $this->showlist = false;
        }
    }
    //Obtener registro seleccionado por su id en la busqueda y agregarlo al carrito
    public function getLibro($id = 0){
        $result = InventarioLibro::select('*')
            ->where('id', $id)
            ->first();
        
        
        Cart::add(array(
            'id' => $result->id, // inique row ID
            'name' => $result->titulo,
            'price' => $result->precio,
            'quantity' => 1,
            'attributes' => array(
                'precio_inventario' => $result->precio,
                'descuento' =>0
            )
        ));
            $this->showlist = false; 
            $this->reset('search'); 
            $this->total = Cart::getTotal();
            $this->subTotal = Cart::getTotal();
            $this->itemsQuantity = Cart::getTotalQuantity();
           // $this->emit('scan-ok','Libro agregado');
           //return view('livewire.ventas.show-ventas',compact('itemsQuantity'));
         // Cart::clear();
         
          $this->emit('scan-ok','Libro agregado');
    }

    public function mount()
    {
        $this->total = Cart::getTotal();
        $this->itemsQuantity = Cart::getTotalQuantity();
    }
    public function render()
    {
        
        return view('livewire.ventas.show-ventas',[
            'cart' => Cart::getContent()->sortBy('titulo'),
            'librosVendidos' => DetalleVenta::select(DB::raw('sum(piezas) as piezas'))
                                        ->join('ventas','detalle_ventas.id_venta','=','ventas.id')
                                        ->join('eventos','ventas.id_evento','=','eventos.id')
                                        ->where('eventos.activo',1)
                                        ->get(),
            'evento' => Evento::select(['id','evento'])
                                        ->where('activo',1)
                                        ->get()
        ]);
    }

   

    protected $listeners =[
        'scan-code' => 'ScanCode',
        'removeItem' => 'removeItem',
        'updateItem' => 'updateItem',
        'clearCart' => 'clearCart',
        'saveSale' => 'saveSale',
        'Varios' => 'Varios',
        'cargarNuevo' => 'cargarNuevo',
        'ajuste' => 'ajuste',
    ];

    public function ScanCode($barcode,$cant = 1)
    {
        $libros = InventarioLibro::where('codigo_barras',$barcode)->first();
        if($libros == null || empty($libros)){
            
            $this->emit('scan-notfound',$barcode);
        }else{
           // Cart::add($libros->id,$libros->codigo_barras,$libros->titulo,$libros->autor,$libros->precio,array());
           Cart::add(array(
            'id' => $libros->id, // inique row ID
            'name' => $libros->titulo,
            'price' => $libros->precio,
            'quantity' => $cant,
            'attributes' => array(
                'precio_inventario' => $libros->precio,
                'descuento' =>0
            )
        ));
            $this->total = Cart::getTotal();
            $this->subTotal = Cart::getTotal();
            $this->itemsQuantity = Cart::getTotalQuantity();
           // $this->emit('scan-ok','Libro agregado');
           //return view('livewire.ventas.show-ventas',compact('itemsQuantity'));
         // Cart::clear();
         
          $this->emit('scan-ok','Libro agregado');
        }   
    }
    public function Varios($titulo){
        $libros = InventarioLibro::where('titulo',$titulo)->first();
        Cart::add(array(
            'id' => $libros->id, // inique row ID
            'name' => $libros->titulo,
            'price' => $libros->precio,
            'quantity' => 1,
            'attributes' => array(
                'precio_inventario' => $libros->precio,
                'descuento' =>0
            )
        ));
        $this->total = Cart::getTotal();
        $this->subTotal = Cart::getTotal();
        $this->itemsQuantity = Cart::getTotalQuantity();
        $this->emitTo('scan-ok','Libro agregado');
    }
    public function removeItem($libroId){
        Cart::remove($libroId);
        $this->total = Cart::getTotal();
        $this->itemsQuantity = Cart::getTotalQuantity();
        $this->emit('scan-ok','Libro eliminado');
    }

    public function updateItem($libroId,$descuento){
        $item = Cart::get($libroId);
        $nuevo_precio = number_format($item->price) - number_format($descuento);
        Cart::update($libroId, array(
            'price' => $nuevo_precio,
            'attributes' => array(
                'precio_inventario' => $item->attributes->precio_inventario,
                'descuento' => $descuento
            )
          ));
         $this->total = Cart::getTotal();
        //$this->total = number_format(Cart::getTotal()) - number_format($descuento);
        $this->itemsQuantity = Cart::getTotalQuantity();
        $this->emitTo('scan-ok','Libro agregado');
    }


    public function clearCart(){
        Cart::clear();
        $this->total = Cart::getTotal();
        $this->subTotal = Cart::getTotal();
        $this->itemsQuantity = Cart::getTotalQuantity();
        $this->emit('scan-ok','Lista borrada');
    }

    /*public function ajuste($monto){
        $this->ajuste=$monto;
        $this->subTotal = Cart::getTotal();
        $libros = InventarioLibro::where('titulo','AJUSTE')->first();
        Cart::add(array(
            'id' => $libros->id, // inique row ID
            'name' => $libros->titulo,
            'price' => $monto,
            'quantity' => 1,
            'attributes' => array()
        ));
        $this->total = Cart::getTotal();
        $this->itemsQuantity = Cart::getTotalQuantity();
    }*/

    public function saveSale($idEvento){
        if($this->total <= 0){
            $this->emit('sale-error','AGREGA LIBROS');
            return;
        }

        DB::beginTransaction();

        try{
            if($this->total > 0){
               $sale = Venta::create([
                'id_evento' => $idEvento,
                'id_user' => Auth()->user()->id,
                'total' => $this->total
                ]); 
            
            }
            

            if($sale){
                $items = Cart::getContent();
                foreach($items as $item){
                    DetalleVenta::create([
                        'precio_venta' => $item->precio,
                        //'libro_id' => $item->id,
                        'id_venta' => $sale->id,
                        'id_inventario' =>  $item->id,
                        'piezas' => $item->quantity,
                        'precio_venta' => $item->price,
                        'descuento' => $item->attributes->descuento
                    ]);

                   // $libro = InventarioVenta::find($item->id);
                   // $libro->save();

                }
            }

            DB::commit();
            Cart::clear();

            $this->total = Cart::getTotal();
            $this->itemsQuantity = Cart::getTotalQuantity();
            $this->emit('sale-ok','Venta registrada con éxito');

        }
        catch(Exception $e){
            DB::rollback();
            $this->emit('sale-error',$e->getMessage());
        }
    }

    public function cargarNuevo($titulo,$autor,$precio,$Code){
        DB::beginTransaction();
        InventarioLibro::create([ 
           // 'id_evento' => '1',
            'codigo_barras' => $Code,
            'titulo' => $titulo,
            'autor' => $autor,
            'precio' => $precio,
            'num_existencia' => '1',
            'codigo_interno' => 'PLL',
            'activo' => '1'
        ]);
        DB::commit();
    }

}