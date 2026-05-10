<div>
<!-- Modal editar -->
<div wire:ignore.self class="modal fade" id="editeDataModal" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="editDataModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editDataModalLabel">Editar Remate</h5>
                <button type="button" wire:click="cancel()" class="close" data-dismiss="modal" aria-label="Close">
                     <span aria-hidden="true close-btn">×</span>
                </button>
            </div>
           <div class="modal-body">
				
                <input type="hidden" wire:model="selected_id">
                <div class="form-group">
                    <label for="detalle"></label>
                    <input wire:model="detalle" type="text" class="form-control" id="detalle" readonly>@error('detalle') <span class="error text-danger">{{ $message }}</span> @enderror
                </div>
                <div class="form-group">
                    <div class="form-check">
                        <input class="form-check-input" wire:model="activo" type="checkbox" id="gridCheck1">
                            <label class="form-check-label" for="gridCheck1">
                                ¿Esta Activo?
                            </label>
                    </div>
                </div>
                
            </div>

            <div class="modal-footer">
                <button type="button" wire:click="cancel()" class="btn btn-secondary close-btn" data-dismiss="modal">Cerrar</button>
                <button type="button" wire:click="update" class="btn btn-primary close-modal" data-dismiss="modal">Guardar</button>
            </div>


        </div>
    </div>
    </div>

    <a data-toggle="modal" data-target="#editeDataModal"  wire:click="edit(1)">
    <div class="info-box">
        <span class="info-box-icon bg-info"><i class="fas fa-cloud"></i></span>
        <div class="info-box-content">
            <span class="info-box-number">Publicaciónes WEB</span>
            <span class="info-box-text">activar / desactivar</span> 
        </div>
    </div>
    </a>
</div>
