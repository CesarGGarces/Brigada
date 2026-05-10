<div class="p-4 card card-outline card-warning">
    <table class="table">
      <thead class="thead-dark">
        <tr>
          <th scope="col">#</th>
          <th scope="col">Titulo</th>
          <th scope="col">Autor</th>
          <th scope="col">Precio</th>
          <th scope="col">Acción</th>
        </tr>
      </thead>
      <tbody>
      @foreach ($cart as $item)
        <tr>
          <th scope="row">1</th>
          <td>{{$item->titulo}}</td>
          <td>{{$item->autor}}</td>
          <td>${{number_format($item->precio,2)}}</td>
          <td>
            <button onclick="Confirm('{{$item->id}}','removeItem','¿Confirmas Descartar este Libro?')" class="btn btn-dark mbmobile">
                <i class="fas fa-trash-alt"></i>
            </button> 
          </td>
        </tr>
        @endforeach
      </tbody>
    </table>    
</div>          
        
        
    
  <!-- /.card-body -->
