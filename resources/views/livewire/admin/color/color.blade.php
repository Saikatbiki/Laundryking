<div>
    <div class="row align-items-center justify-content-between mb-4">
        <div class="col">
            <h5 class="fw-500 text-white">Colors</h5>
        </div>
        <div class="col-auto">
            <a data-bs-toggle="modal" data-bs-target="#addcolor" wire:click="resetInputFields" class="btn btn-icon btn-3 btn-white text-primary mb-0">
                <i class="fa fa-plus me-2"></i> Add New Color
            </a>
        </div>
    </div>
    <div class="row">
        <div class="col-12">
            <div class="card mb-4">
                <div class="card-header p-4">
                    <div class="row">
                        <div class="col-md-12">
                            <input type="text" class="form-control" placeholder="{{ $lang->data['search_here'] ?? 'Search here' }}" wire:model="search">
                        </div>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table align-items-center mb-0">
                            <thead class="bg-light">
                            <tr>
                                <th class="text-uppercase text-secondary text-xs opacity-7">#</th>
                                <th class="text-uppercase text-secondary text-xs opacity-7 ps-2">Name</th>
                                <th class="text-uppercase text-secondary text-xs opacity-7 ps-2">Preview</th>
                                <th class="text-secondary opacity-7"></th>
                            </tr>
                            </thead>
                            <tbody>
                            @php
                                $i = 1;
                            @endphp
                            @if(count($colors) > 0)
                                @foreach ($colors as $row)
                                
                                    <tr>
                                        <td><p class="text-sm px-3 mb-0">{{ $i++ }}</p></td>
                                        <td><p class="text-sm font-weight-bold mb-0">{{ $row->color_name }}</p></td>
                                        
                                        <td class="">
                                            @if($row->type == 1)
                                           <p style="background:{{ $row->color_code }}; width: 50px; padding: 10px; display: inherit;"></p> 
                                           @else
                                           <img src="{{ asset('uploads/color/' . $row->image) }}" style="width:30px;">
                                           @endif
                                        </td>
                                        <td>
                                            <a data-bs-toggle="modal" wire:click="edit({{ $row->id }})" data-bs-target="#editcolor" type="button" class="badge badge-xs badge-warning fw-600 text-xs">
                                                {{ $lang->data['edit'] ?? 'Edit' }}
                                            </a>
                                            <a data-bs-toggle="modal" data-bs-target="#deletebrand" type="button" wire:click="deleteId({{ $row->id }})" class="ms-2 badge badge-xs badge-danger text-xs fw-600">
                                                {{ $lang->data['delete'] ?? 'Delete' }}
                                            </a>
                                        </td>
                                    </tr>
                                     @endforeach
                            @else
                                <tr>
                                    <td colspan="4" style="text-align: center;">
                                        <?php echo "No data found"; ?>
                                    </td>
                                </tr>
                            @endif
                               
                            
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div wire:ignore.self class="modal fade" id="addcolor" tabindex="-1" role="dialog" aria-labelledby="addcolor" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title fw-600">Add Color</h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form enctype="multipart/form-data">
                    <div class="modal-body">
                        <div class="row g-3 align-items-center">
                            <div class="col-md-12">
                                <label class="form-label">{{ $lang->data['type'] ?? 'Type' }}<span class="text-danger">*</span></label>
                               <select class="form-control" wire:model="type">
                                   <option value="">Select Type</option>
                                   <option value="1">Color</option>
                                   <option value="2">Check / Pattern</option>
                               </select>
                                @error('type')
                                <span class="error text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="col-md-12">
                                <label class="form-label">{{ $lang->data['color_name'] ?? 'Name' }}<span class="text-danger">*</span></label>
                                <input type="text" required class="form-control" placeholder="{{ $lang->data['enter_color_name'] ?? 'Enter Name' }}" wire:model="color_name">
                                @error('color_name')
                                <span class="error text-danger">The name field is required</span>
                                @enderror
                            </div>
                            @if($type == 1)
                            <div class="col-md-12">
                                <label class="form-label">{{ $lang->data['color_code'] ?? 'Color Code' }}</label>
                                <input type="color" pattern="^#+([a-fA-F0-9]{6}|[a-fA-F0-9]{3})$" class="form-control mt-2 image-file" wire:model="color_code">
                                
                            </div>
                            @endif
                            @if($type == 2)
                                <div class="col-md-12">
                                <label class="form-label">{{ $lang->data['image'] ?? 'Image' }}</label>
                                <input type="file" class="form-control mt-2 image-file" wire:model="photo">
                                
                            </div>
                            @endif
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ $lang->data['cancel'] ?? 'Cancel' }}</button>
                        <button type="submit" class="btn btn-primary" wire:click.prevent="store()">{{ $lang->data['save'] ?? 'Save' }}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div wire:ignore.self class="modal fade" id="editcolor" tabindex="-1" role="dialog" aria-labelledby="editcolor" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title fw-600">Edit Color</h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form>
                    <div class="modal-body">
                        <div class="row g-3 align-items-center">

                            <div class="col-md-12">
                                <label class="form-label">{{ $lang->data['type'] ?? 'Type' }}<span class="text-danger">*</span></label>
                               <select class="form-control" wire:model="type">
                                   <option value="">Select Type</option>
                                   <option value="1">Color</option>
                                   <option value="2">Check / Pattern</option>
                               </select>
                                @error('type')
                                <span class="error text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="col-md-12">
                                <label class="form-label">{{ $lang->data['color_name'] ?? 'Name' }}<span class="text-danger">*</span></label>
                                <input type="text" required class="form-control" placeholder="{{ $lang->data['enter_color_name'] ?? 'Enter Color Name' }}" wire:model="color_name">
                                @error('brand_name')
                                <span class="error text-danger">The name field is required</span>
                                @enderror
                            </div>
                            @if($type == 1)
                            <div class="col-md-12">
                                <label class="form-label">{{ $lang->data['color_code'] ?? 'Color Code' }}</label>
                                <input type="color" pattern="^#+([a-fA-F0-9]{6}|[a-fA-F0-9]{3})$" class="form-control mt-2 image-file" wire:model="color_code">
                                
                            </div>
                            @endif
                            @if($type == 2)
                                <div class="col-md-12">
                                <label class="form-label">{{ $lang->data['image'] ?? 'Image' }}</label>
                                <input type="file" class="form-control mt-2 image-file" wire:model="photo">
                                <img src="{{ asset('uploads/color/' . $showphoto) }}" style="width:25px;">
                            </div>
                            @endif
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ $lang->data['cancel'] ?? 'Cancel' }}</button>
                        <button type="submit" class="btn btn-primary" wire:click.prevent="update()">{{ $lang->data['save'] ?? 'Save' }}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div wire:ignore.self class="modal fade" id="deletebrand" tabindex="-1" role="dialog" aria-labelledby="deletebrand" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title fw-600">Delete Color</h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <p>Are you sure want to delete?</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ $lang->data['cancel'] ?? 'Cancel' }}</button>
                    <button type="submit" class="btn btn-primary" wire:click.prevent="delete()">{{ $lang->data['delete'] ?? 'Delete' }}</button>
                </div>
            </div>
        </div>
    </div>
</div>
