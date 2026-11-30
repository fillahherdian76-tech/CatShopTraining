<div class="sidebar">
  <div class="logo-details">
    <i class="bx bx-category"></i>
    <span class="logo_name">CatShop</span>
  </div>
  <ul class="nav-links">
    <li>
      <a href="{{ route('home') }}">
        <i class="bx bx-grid-alt"></i>
        <span class="links_name">Storefront</span>
      </a>
    </li>
    <li>
      <a href="{{ route('category.index') }}" class="{{ request()->is('category*') ? 'active' : '' }}">
        <i class="bx bx-box"></i>
        <span class="links_name">Categories</span>
      </a>
    </li>
    <li>
      <a href="{{ route('transaction.index') }}" class="{{ request()->is('transaction*') ? 'active' : '' }}">
        <i class="bx bx-list-ul"></i>
        <span class="links_name">Transaction</span>
      </a>
    </li>
  </ul>
</div>
