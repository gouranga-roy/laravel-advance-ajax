@extends('layouts.app')

@section('content')
<div class="container-fluid w-75 mt-3">
    <div class="row">
        <div class="col-md-12 col-sm-12 col-lg-12">
            <div class="card px-5 py-5">
                <div class="table-title">
                    <div class="row">
                        <div class="col-sm-6">
                            <h2>Manage <b>Employees</b></h2>
                        </div>
                        <div class="col-sm-6">
                            <a href="#" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addEmployeeModal"><i class="material-icons">&#xE147;</i> <span>Add New Employee</span></a>
                        </div>
                    </div>
                </div>
                <div class="succMessage"></div>
                <table class="table table-hover" id="tableData">
                    <thead>
                        <tr class="bg-light">
                            <th>SL</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Address</th>
                            <th>Status</th>
                            <th>Created At</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody id="tableList">
                        @foreach($students as $key => $item)
                        <tr>
                            <td>{{ $key+1 }}</td>
                            <td>
                                <img style="width:40px;height:40px; object-fit:cover;border-radius:50%; margin-right:4px;" src="{{  $item->photo }}" alt="">
                                {{ $item->name }}
                            </td>
                            <td>{{ $item->email }}</td>
                            <td>{{ $item->phone }}</td>
                            <td>{{ $item->address }}</td>
                            <td>{{ $item->status }}</td>
                            <td>{{ $item->created_at->diffForHumans() }}</td>

                            <td>
                                <div class="d-flex">
                                    <a href="javascript:void(0);" class="show_button" data-id="{{ $item->id }}" data-bs-toggle="modal" data-bs-target="#showEmployeeModal"><i class="material-icons" data-toggle="tooltip" title="Edit">&#xE8F4;</i></a>
                                    <a href="javascript:void(0);" class="edit_button" data-id="{{ $item->id }}" data-bs-toggle="modal" data-bs-target="#editEmployeeModal"><i class="material-icons" data-toggle="tooltip" title="Edit">&#xE254;</i></a>
                                    <a href="#" class="delete_button" data-id="{{ $item->id }}">
                                        <i class="material-icons" title="Delete">&#xE872;</i>
                                    </a>

                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection