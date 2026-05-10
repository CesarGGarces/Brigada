<div>
   
    <!--
    <div class="form-group row">
        <div class="col-md-4">
            <input class="form-control " wire:model="search" type="text" placeholder="Buscar Evento">
        </div>
    </div>
-->
<h3><b>Historial Cortes de Caja</b></h3>
    <div class="card">
        <div class="card-body">
            @if($cortes->count())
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
                    </tr>
                </thead>
                <tbody>
                    @foreach ($cortes as $corte)
                    <tr>
                        <td>{{$corte->name}}</td>
                        <td>{{$corte->fecha}}</td>
                        <td>{{$corte->ventas}}</td>
                        <td>${{number_format($corte->total,2)}}</td>
                        <td>{{$corte->created_at}}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            @else
            <div class="card-body">
                <h3>No existe ningún registro con corte</h3>
            </div>

            @endif

            

        </div>
        
    </div>
    <script>
 

    $(document).ready(function () {
        $('#example').DataTable();
    });

</script>

</div>