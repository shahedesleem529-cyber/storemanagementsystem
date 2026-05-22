<h1>Suppliers List</h1>
<table border="1" cellpadding="5">
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Contact</th>
    </tr>
    @foreach($suppliers as $supplier)
    <tr>
        <td>{{ $supplier->id }}</td>
        <td>{{ $supplier->SupplierName }}</td>
        <td>{{ $supplier->ContactInfo }}</td>
    </tr>
    @endforeach
</table>
