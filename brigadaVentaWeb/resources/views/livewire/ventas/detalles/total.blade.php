<div class="p-4 card card-outline card-success">
    <label class="display-4" id="total">Total: ${{number_format($total,2)}}</label>
    <imput type="hidden" id="hiddenTotal" value="{{$total}}">
    <div class="card-footer">
        <form >
          <!--
          <br> 
          <div class="form-check checkbox-xl">
            <input class="form-check-input" type="checkbox" name="ajuste" id="check_ajuste" >
            <label class="form-check-label" >
               Ajustar Total
            </label>
          </div>
          <div >
          <br>
          <div class="input-group" id="ajuste">
            <span class="input-group-addon"><i class="fas fa-dollar-sign fa-2x"></i></span>
              <input class="form-control" id="txt_ajuste" type="text" placeholder="Ajuste">
          </div>
          <br>
          <button type="button" id="btn_cambiar" class="btn btn-info"><i class="fas fa-calculator"></i> Ajustar Total</button>
          <br>
          </div>-->
          <br>
         <!-- <div class ="input-group">
            <textarea class="form-control" placeholder="Comentario" rows="3"></textarea>
          </div> -->
          <div class="row">
	    <div class="col-md-2 col-xs-5">
              <button type="button" id="btn13" class="btn btn-outline-info">$20 </button>
            </div>
            <div class="col-md-2 col-xs-5">
              <button type="button" id="btn1" class="btn btn-outline-info">$25 </button>
            </div>
            <div class="col-md-2 col-xs-5">
              <button type="button" id="btn2" class="btn btn-outline-info">$30 </button>
            </div>
            <div class="col-md-2 col-xs-5">
              <button type="button" id="btn3" class="btn btn-outline-info">$40 </button>
            </div>
            <div class="col-md-2 col-xs-5">
              <button type="button" id="btn4" class="btn btn-outline-info">$50 </button>
            </div>
          </div>
          <br>
          <div class="row">
            <div class="col-md-2 col-xs-5">
              <button type="button" id="btn5" class="btn btn-outline-info">$60</button>
            </div>
            <div class="col-md-2 col-xs-5">
              <button type="button" id="btn6" class="btn btn-outline-info">$70</button>
            </div>
	    <div class="col-md-2 col-xs-5">
              <button type="button" id="btn14" class="btn btn-outline-info">$75 </button>
            </div>
            <div class="col-md-2 col-xs-5">
              <button type="button" id="btn7" class="btn btn-outline-info">$80</button>
            </div>
            <div class="col-md-2 col-xs-5">
              <button type="button" id="btn8" class="btn btn-outline-info">$90 </button>
            </div>
          </div>
          <br>
          <div class="row">
            <div class="col-md-2 col-xs-5">
              <button type="button" id="btn9" class="btn btn-outline-info">$100</button>
            </div>
            <div class="col-md-2 col-xs-5">
              <button type="button" id="btn10" class="btn btn-outline-info">$150</button>
            </div>
            <div class="col-md-2 col-xs-5">
              <button type="button" id="btn11" class="btn btn-outline-info">$170</button>
            </div>
	    <div class="col-md-2 col-xs-5">
              <button type="button" id="btn15" class="btn btn-outline-info">$200 </button>
            </div>
            <div class="col-md-2 col-xs-5">
              <button type="button" id="btn12" class="btn btn-outline-info">$250 </button>
            </div>
          </div>
        </form>
    </div>
    <div wire:loading.inline wire:target="saveSale">
      <h4 class="text-danger text-center">Guardando Venta...</h4>
    </div>
</div>