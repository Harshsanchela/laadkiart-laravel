<nav id="sidebarMenu" class="sidebar bg-white border-r border-slate-200">
<div class="sticky top-20 overflow-y-auto h-full">
<ul class="nav flex-column pt-4 space-y-1">
<li class="nav-item px-3">
<a class="nav-link active bg-gradient-to-r from-indigo-50 to-purple-50 border-l-4 border-indigo-600 text-indigo-700 font-bold px-4 py-3 rounded-r-lg transition-all" aria-current="page" href="{{ route('admin') }}">
<i class="bi bi-speedometer2 text-indigo-600"></i> Dashboard
</a>
</li>
<li class="nav-item px-3">
<a class="nav-link hover:bg-slate-100 text-slate-700 hover:text-slate-900 px-4 py-3 rounded-lg transition-all font-semibold" href="{{ route('users-show') }}">
<i class="bi bi-people text-slate-600"></i> Users
</a>
</li>
<li class="nav-item px-3">
<a class="nav-link hover:bg-slate-100 text-slate-700 hover:text-slate-900 px-4 py-3 rounded-lg transition-all font-semibold" href="#">
<i class="bi bi-box text-slate-600"></i> Products
</a>
</li>
<li class="nav-item px-3">
<a class="nav-link hover:bg-slate-100 text-slate-700 hover:text-slate-900 px-4 py-3 rounded-lg transition-all font-semibold" href="{{ route('addcategory') }}">
<i class="bi bi-tag text-slate-600"></i> Add Category
</a>
</li>
<li class="nav-item px-3">
<a class="nav-link hover:bg-slate-100 text-slate-700 hover:text-slate-900 px-4 py-3 rounded-lg transition-all font-semibold" href="{{ route('addsubcategory') }}">
<i class="bi bi-tags text-slate-600"></i> Add Subcategory
</a>
</li>

<li class="nav-item px-3">
<a class="nav-link hover:bg-slate-100 text-slate-700 hover:text-slate-900 px-4 py-3 rounded-lg transition-all font-semibold" href="{{ route('addproduct') }}">
<i class="bi bi-bag text-slate-600"></i> Add Product
</a>
</li>


<li class="nav-item px-3">
<a class="nav-link hover:bg-slate-100 text-slate-700 hover:text-slate-900 px-4 py-3 rounded-lg transition-all font-semibold" href="#">
<i class="bi bi-bar-chart text-slate-600"></i> Reports
</a>
</li>
<li class="nav-item px-3">
<a class="nav-link hover:bg-slate-100 text-slate-700 hover:text-slate-900 px-4 py-3 rounded-lg transition-all font-semibold" href="{{ url('admin/orders') }}">
<i class="bi bi-file-earmark-text text-slate-600"></i> Orders
</a>
</li>
</ul>

    <h6 class="sidebar-heading text-slate-500 font-bold px-5 mt-8 mb-3 text-xs uppercase tracking-widest">Tools</h6>
    <ul class="nav flex-column mb-4 space-y-1 px-3">
        <li class="nav-item">
            <a class="nav-link hover:bg-slate-100 text-slate-700 hover:text-slate-900 px-4 py-3 rounded-lg transition-all font-semibold" href="#">
                <i class="bi bi-sliders text-slate-600"></i> System Settings
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link hover:bg-slate-100 text-slate-700 hover:text-slate-900 px-4 py-3 rounded-lg transition-all font-semibold" href="#">
                <i class="bi bi-clock-history text-slate-600"></i> Activity Log
            </a>
        </li>
    </ul>
</div>


</nav>
