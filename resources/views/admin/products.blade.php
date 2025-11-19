@extends('layouts.admin')

@section('title', 'Manage Products')
@section('page-title', 'Products Management')

@section('content')
<div class="container-fluid py-4">
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="search-box">
                <i class="fas fa-search"></i>
                <input type="text" class="form-control" id="searchInput" placeholder="Search products..." onkeyup="searchProducts()">
            </div>
        </div>
        <div class="col-md-4">
            <div class="btn-group">
                <a href="?category=" class="btn filter-btn {{ request('category') == '' ? 'btn-dark' : 'btn-outline-dark' }}">All</a>
                <a href="?category=men" class="btn filter-btn {{ request('category') == 'men' ? 'btn-dark' : 'btn-outline-dark' }}">Men</a>
                <a href="?category=women" class="btn filter-btn {{ request('category') == 'women' ? 'btn-dark' : 'btn-outline-dark' }}">Women</a>
                <a href="?category=kids" class="btn filter-btn {{ request('category') == 'kids' ? 'btn-dark' : 'btn-outline-dark' }}">Kids</a>
            </div>
        </div>
        <div class="col-md-4 text-end">
            <a href="{{ route('admin.products.create') }}" class="btn btn-dark">
                <i class="fas fa-plus"></i> Add New Product
            </a>
        </div>
    </div>

    <div class="card">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0" id="productsTable">
                    <thead>
                        <tr>
                            <th style="width: 80px;">Image</th>
                            <th>Product Name</th>
                            <th>Category</th>
                            <th>Price</th>
                            <th>Stock</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($products as $product)
                        <tr>
                            <td>
                                @if($product->image)
                                <img src="{{ asset($product->image) }}" alt="{{ $product->name }}" 
                                     style="width: 60px; height: 60px; object-fit: cover; border-radius: 4px;">
                                @else
                                <div style="width: 60px; height: 60px; background: #f5f5f5; border-radius: 4px; display: flex; align-items: center; justify-content: center;">
                                    <i class="fas fa-image text-muted"></i>
                                </div>
                                @endif
                            </td>
                            <td>
                                <strong>{{ $product->name }}</strong>
                                <br>
                                <small class="text-muted">{{ $product->slug }}</small>
                            </td>
                            <td><span class="badge bg-primary">{{ ucfirst($product->category) }}</span></td>
                            <td><strong>Rp {{ number_format($product->price, 0, ',', '.') }}</strong></td>
                            <td>
                                @if($product->stock > 10)
                                <span class="badge bg-success">{{ $product->stock }}</span>
                                @elseif($product->stock > 0)
                                <span class="badge bg-warning">{{ $product->stock }}</span>
                                @else
                                <span class="badge bg-danger">Out of Stock</span>
                                @endif
                            </td>
                            <td>
                                <form action="{{ route('admin.products.toggle-status', $product->id) }}" method="POST" style="display: inline;">
                                    @csrf
                                    <button type="submit" class="btn btn-sm {{ $product->is_active ? 'btn-success' : 'btn-secondary' }}">
                                        {{ $product->is_active ? 'Active' : 'Inactive' }}
                                    </button>
                                </form>
                            </td>
                            <td>
                                <div class="btn-group">
                                    <a href="{{ route('admin.products.edit', $product->id) }}" class="btn btn-sm btn-outline-dark">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('admin.products.delete', $product->id) }}" method="POST" 
                                          onsubmit="return confirm('Are you sure you want to delete this product?');" style="display: inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted">
                                <i class="fas fa-box fa-3x mb-3"></i>
                                <p>No products found</p>
                                <a href="{{ route('admin.products.create') }}" class="btn btn-dark">Add Your First Product</a>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="mt-4">
        {{ $products->links() }}
    </div>
</div>
@endsection

@section('extra-js')
<script>
function searchProducts() {
    const input = document.getElementById('searchInput');
    const filter = input.value.toUpperCase();
    const table = document.getElementById('productsTable');
    const tr = table.getElementsByTagName('tr');

    for (let i = 1; i < tr.length; i++) {
        const td = tr[i].getElementsByTagName('td');
        let found = false;
        
        for (let j = 0; j < td.length; j++) {
            if (td[j]) {
                const txtValue = td[j].textContent || td[j].innerText;
                if (txtValue.toUpperCase().indexOf(filter) > -1) {
                    found = true;
                    break;
                }
            }
        }
        
        tr[i].style.display = found ? '' : 'none';
    }
}
</script>
@endsection
