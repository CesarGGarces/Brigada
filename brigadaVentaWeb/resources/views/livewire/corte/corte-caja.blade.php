
<div>
   
    <h3><b>Corte de Caja</b></h3>
    <div class="card">
        <div class="card-body">
            @if($ventas->count())
            <table class="table table-striped">
                <thead>
                    <tr>
                        
                        <th class="cursor-pointer" wire:click="order('evento')">
                            Nombre
                        </th>
                        <th class="cursor-pointer" wire:click="order('fecha')">
                            Fecha
                        </th>
                        <th class="cursor-pointer" >
                            Ventas
                        </th>
                        <th>Total</th>
                        <th>Acción</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($ventas as $venta)
                    <tr>
                        <td>{{$venta->name}}</td>
                        <td>{{$venta->fecha}}</td>
                        <td>{{$venta->ventas}}</td>
                        <td>${{number_format($venta->total,2)}}</td>
                        <td>
                            <a class="btn btn-info btn-sm" wire:click="$emit('ejecutaCorte','{{$venta->fecha}}',{{$venta->id_user}})"><i class="fas fa-hand-holding-usd"></i> Ejecutar Corte </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            @else
            <div class="card-body">
                <h3>No existe ningún registro sin corte</h3>
            </div>

            @endif

            

        </div>
        
    </div>
    <script>
    livewire.on('ejecutaCorte',(fechaCorte,usuarioId) =>{
        Swal.fire({
            title: 'Estas seguro de ejecutar el corte?',
            text: "No podras revertir el corte!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Si, Ejecutar!'
        }).then((result) => {
            if (result.isConfirmed) {

                livewire.emitTo('corte-caja','CorteEjec',fechaCorte,usuarioId);

                Swal.fire(
                    'Corte ',
                    'tu registro fue procesado.',
                    'success'
                )
            }
        })
    });

    $(document).ready(function () {
        $('#example').DataTable();
    });

</script>

</div>