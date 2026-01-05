<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between ">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Permissions') }}
        </h2>
        <br>
        <a href="{{ route('permissions.create') }}" class="btn-primary">Add New Permission</a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
           
              <x-message></x-message>

          
         <div class="table-container">
    <table class="custom-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Created At</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($permissions as $permission)
                <tr>
                    <td>{{ $permission->id }}</td>
                    <td>{{ $permission->name }}</td>
                    <td>{{ $permission->created_at->format('d M Y') }}</td>
                    <td class="action-btns">
                        <a href="{{ route('permissions.edit', $permission->id) }}" class="btn btn-edit">Edit</a>
                        <form action="{{ route('permissions.destroy', $permission->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-delete">Delete</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

   <div class="my-3">
     {{ $permissions->links() }}
   </div>
</div>

        </div>
    </div>
</x-app-layout>
<style>
    /* Table container */
.table-container {
    background: #ffffff;
    padding: 10px;
    border-radius: 8px;
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.08);
    overflow-x: auto;
}

/* Table */
.custom-table {
    width: 100%;
    border-collapse: collapse;
    font-family: Arial, sans-serif;
}

/* Header */
.custom-table thead {
    background-color: #1f2937;
    color: #ffffff;
}

.custom-table th {
    padding: 14px;
    text-align: left;
    font-size: 14px;
    text-transform: uppercase;
}

/* Body */
.custom-table td {
    padding: 12px 14px;
    border-bottom: 1px solid #e5e7eb;
    font-size: 14px;
}

/* Row hover */
.custom-table tbody tr:hover {
    background-color: #f9fafb;
}

/* Action buttons */
.action-btns {
    display: flex;
    gap: 8px;
}

.btn {
    padding: 6px 12px;
    font-size: 13px;
    border-radius: 4px;
    text-decoration: none;
    color: #ffffff;
    transition: 0.2s ease-in-out;
}

/* Edit button */
.btn-edit {
    background-color: #1f2937;
}

.btn-edit:hover {
    background-color: #2563eb;
}

/* Delete button */
.btn-delete {
    background-color: #ef4444;
}

.btn-delete:hover {
    background-color: #dc2626;
}

/* Mobile responsive */
@media (max-width: 768px) {
    .custom-table th,
    .custom-table td {
        padding: 10px;
        font-size: 13px;
    }
}

       .btn-primary {
        background-color: #2d3748;
        color:#ffffff;
        padding: 7px 18px;
        border: none;
        border-radius: 5px;
        font-size: 14px;
        cursor: pointer;
    }
    .btn-primary:hover {
        background-color:  #1a202c;
    }
</style>
