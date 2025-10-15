<!doctype html>
<html lang="en">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>CRUD Template</title>
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap@5.0.2_dist_css_bootstrap.min.css') }}">
    <link rel="stylesheet" href="https://fonts.googleapis.com/icon?family=Material+Icons">
    <link rel="stylesheet" href="{{ asset('assets/css/dataTables.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
</head>

<body>
    @section('content')
    @show()

    @include('layouts.modal')

    <!-- Js Files -->
    <script src="{{ asset('assets/js/code.jquery.com_jquery-3.7.0.min.js') }}"></script>
    <script src="{{ asset('assets/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('assets/js/bootstrap@5.0.2_dist_js_bootstrap.bundle.min.js') }}"></script>

    <script>
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        console.log(window);

        let tableData = $('#tableData');
        tableData.DataTable({
            order: [
                [0, 'asc']
            ],
            lengthMenu: [5, 10, 15, 20]
        });

        // Image Preview
        document.getElementById('photo').addEventListener('change', function(event) {
            let file = event.target.files[0];
            let preview = document.querySelector('.image-preview');

            if (file) {
                let reader = new FileReader();
                reader.onload = function(e) {
                    preview.src = e.target.result;
                    preview.style.display = 'block';
                }
                reader.readAsDataURL(file);
            } else {
                preview.src = '';
                preview.style.display = 'none';
            }
        });

        // Image Preview Edit
        document.getElementById('edit_photo').addEventListener('change', function(event) {
            let file = event.target.files[0];
            let preview = document.querySelector('.editItem-preview');

            if (file) {
                let reader = new FileReader();
                reader.onload = function(e) {
                    preview.src = e.target.result;
                }
                reader.readAsDataURL(file);
            } else {
                preview.src = '';
            }
        });

        // Student Create
        $(document).on('submit', '#save-form', function(e) {
            e.preventDefault();

            // Create FormData object to handle text + file data
            let formData = new FormData(this);

            $.ajax({
                url: "{{ route('student.create') }}",
                method: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function(succ) {
                    if (succ.status == 'success') {
                        $('.modal').modal('hide');
                        $('#save-form')[0].reset();
                        $('.table').load(location.href + ' .table');
                        $('.succMessage').html("<div class='alert alert-success alert-dismissible fade show' role='alert'> " + succ.success + "<button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button></div>");
                    }
                    console.log(succ);
                },
                error: function(err) {
                    let error = err.responseJSON;
                    $.each(error.errors, function(index, value) {
                        $('.errorMessage').html("<div class='alert alert-danger alert-dismissible fade show' role='alert'> " + value + "<button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button></div>");
                    });
                }
            });
        });

        // Student Show
        $(document).on('click', '.show_button', function(e) {
            e.preventDefault();

            let employee_id = $(this).data('id');

            $.ajax({
                url: "{{ route('student.show') }}", // your backend route
                method: "GET",
                data: {
                    id: employee_id
                },
                success: function(res) {
                    if (res.status === 'success') {
                        $('#show_name').text(' ' + res.data.name);
                        $('#show_email').text(' ' + res.data.email);
                        $('#show_phone').text(' ' + res.data.phone);
                        $('#show_address').text(' ' + res.data.address);
                        $('#show_message').text(' ' + res.data.message);
                        $('#show_photo').attr('src', '/' + res.data.photo);

                        $('#showEmployeeModal').modal('show');
                    }
                },
                error: function(err) {
                    console.log(err);
                }
            });
        });


        // Student Edit
        $(document).on('click', '.edit_button', function() {
            let id = $(this).data('id');

            $.ajax({
                url: "{{ route('student.edit') }}",
                method: 'GET',
                data: {
                    id: id
                },
                success: function(res) {
                    if (res.status === 'success') {
                        $('#update_id').val(res.data.id);
                        $('#edit_name').val(res.data.name);
                        $('#edit_email').val(res.data.email);
                        $('#edit_phone').val(res.data.phone);
                        $('#edit_address').val(res.data.address);
                        $('#edit_message').val(res.data.message);
                        $('.editItem-preview').attr('src', res.data.photo);
                        $('#studentModal').modal('show');
                    } else {
                        alert(res.message || 'Something went wrong');
                    }
                },
                error: function(err) {
                    console.log(err);
                }
            });
        });

        // Student Update
        $(document).on('submit', '#edit-form', function(e) {
            e.preventDefault();

            let formData = new FormData(this);

            $.ajax({
                url: "{{ route('student.update') }}",
                method: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function(succ) {
                    console.log(succ);

                    if (succ.status === 'success') {
                        $('#editEmployeeModal').modal('hide');
                        $('#edit-form')[0].reset();

                        $('.table').load(location.href + ' .table');

                        $('.succMessage').html(`
                    <div class='alert alert-success alert-dismissible fade show' role='alert'>
                        ${succ.success}
                        <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
                    </div>
                `);
                    }
                    console.log(succ);
                },
                error: function(err) {
                    let error = err.responseJSON;
                    $('.errorMessage').html('');
                    $.each(error.errors, function(index, value) {
                        $('.errorMessage').append(`
                    <div class='alert alert-danger alert-dismissible fade show' role='alert'>
                        ${value}
                        <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
                    </div>
                `);
                    });
                }
            });
        });

        // Store ID when clicking delete button
        $(document).on('click', '.delete_button', function(e) {
            e.preventDefault();
            let id = $(this).data('id');
            $('#deleteID').val(id);
            $('#deleteEmployeeModal').modal('show');
        });

        $('#confirmDelete').on('click', function() {
            let id = $('#deleteID').val();

            $.ajax({
                url: "{{ route('student.delete') }}",
                method: "get",
                data: {
                    id: id,
                },
                success: function(res) {
                    if (res.status === 'success') {
                        $('#deleteEmployeeModal').modal('hide'); // close modal

                        // Reload table
                        $('.table').load(location.href + ' .table');

                        // Show success message
                        $('.succMessage').html(`
                    <div class='alert alert-success alert-dismissible fade show' role='alert'>
                        ${res.message}
                        <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
                    </div>
                `);
                    } else {
                        alert(res.message || 'Something went wrong');
                    }
                },
                error: function(err) {
                    console.log(err);
                    alert('Something went wrong');
                }
            });
        });
    </script>

</body>

</html>