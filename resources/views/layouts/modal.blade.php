<!-- Add Employee -->
<div class="modal fade" id="addEmployeeModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="save-form" enctype="multipart/form-data">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Add Employee</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="errorMessage"></div>
                    <div class="container">
                        <div class="row">
                            <div class="col-12 p-1">
                                <label class="form-label">Employee Name *</label>
                                <input type="text" class="form-control" name="name" id="name">
                                <span class="nameError text-danger"></span>
                            </div>
                            <div class="col-12 p-1">
                                <label class="form-label">Employee Email *</label>
                                <input type="text" class="form-control" name="email" id="email">
                                <span class="emailError text-danger"></span>
                            </div>
                            <div class="col-12 p-1">
                                <label class="form-label">Employee Phone *</label>
                                <input type="text" class="form-control" name="phone" id="phone">
                                <span class="phoneError text-danger"></span>
                            </div>
                            <div class="col-12 p-1">
                                <label class="form-label">Address *</label>
                                <input type="text" class="form-control" name="address" id="address">
                            </div>
                            <div class="col-12 p-1">
                                <label class="form-label">Message</label>
                                <textarea class="form-control" name="message" id="message"></textarea>
                            </div>
                            <div class="col-12 p-1">
                                <label class="form-label">Photo</label>
                                <input type="file" class="form-control" name="photo" id="photo" accept="image/*">
                            </div>
                            <div class="col-12 p-1">
                                <img src="" class="image-preview" alt="Crud" width="150" style="display:none; border-radius:8px;">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button id="modal-close" type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Created</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Show Modal HTML -->
<div class="modal fade" id="showEmployeeModal" tabindex="-1" aria-labelledby="showEmployeeModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="showEmployeeModalLabel">Show Student</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

      <div class="modal-body">
        <p><strong>Name:</strong> <span id="show_name"></span></p>
        <p><strong>Email:</strong> <span id="show_email"></span></p>
        <p><strong>Phone:</strong> <span id="show_phone"></span></p>
        <p><strong>Address:</strong> <span id="show_address"></span></p>
        <p><strong>Message:</strong> <span id="show_message"></span></p>
        <img id="show_photo" src="" alt="Employee Photo" class="img-fluid rounded mt-2" style="max-width: 100%; height: auto;">
      </div>

      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>


<!-- Edit Modal HTML -->
<div class="modal fade" id="editEmployeeModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <form id="edit-form" enctype="multipart/form-data">
            @csrf
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Edit Employee</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="succMessage"></div>
                <div class="errorMessage"></div>
                <div class="modal-body">
                    <div class="container">
                        <div class="row">
                            <input type="hidden" id="update_id" name="update_id">
                            <div class="col-12 p-1">
                                <label class="form-label">Employee Name *</label>
                                <input type="text" class="form-control" name="edit_name" id="edit_name">
                                <span class="nameError text-danger"></span>
                            </div>
                            <div class="col-12 p-1">
                                <label class="form-label">Employee Email *</label>
                                <input type="text" class="form-control" name="edit_email" id="edit_email">
                                <span class="emailError text-danger"></span>
                            </div>
                            <div class="col-12 p-1">
                                <label class="form-label">Employee Phone *</label>
                                <input type="text" class="form-control" name="edit_phone" id="edit_phone">
                                <span class="phoneError text-danger"></span>
                            </div>
                            <div class="col-12 p-1">
                                <label class="form-label">Address *</label>
                                <input type="text" class="form-control" name="edit_address" id="edit_address">
                            </div>
                            <div class="col-12 p-1">
                                <label class="form-label">Message</label>
                                <textarea class="form-control" name="edit_message" id="edit_message"></textarea>
                            </div>
                            <div class="col-12 p-1">
                                <label class="form-label">Photo</label>
                                <input type="file" class="form-control" name="edit_photo" id="edit_photo" accept="image/*">
                            </div>
                            <div class="col-12 p-1">
                                <img src="" class="editItem-preview" alt="Crud" style="width:140px;height:140px; object-fit:cover;border-radius:50%;">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Update</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Delete Modal HTML -->
<div class="modal fade" id="deleteEmployeeModal" tabindex="-1" aria-labelledby="deleteEmployeeModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="deleteEmployeeModalLabel">Delete Employee</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body">
                <input type="hidden" id="deleteID" />
                <h3 class="mt-3 text-warning">Delete!</h3>
                <p class="mb-3">Once deleted, you can't get it back.</p>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn shadow-sm btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" id="confirmDelete" class="btn shadow-sm btn-danger">Delete</button>
            </div>
        </div>
    </div>
</div>
