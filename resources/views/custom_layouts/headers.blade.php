<div class="header shop-header">

  <!-- LEFT: Logo + Text -->
  <div class="brand-area">
    <img src="{{ asset('images/logo1.png') }}" alt="Logo" class="shop-logo">

    <div class="shop-text">
      <h2 class="shop-name">BENGAL TRADERS</h2>
      <p class="page-title"><i class="fa-solid fa-gauge"></i> Dashboard – Today's situation</p>
    </div>
  </div>

  <!-- RIGHT: Profile -->
  <div class="profile-box">
    <img src="{{ asset('images/profile.webp') }}" alt="Profile" class="profile-img" onclick="toggleProfileMenu()">

    <div class="profile-menu" id="profileMenu">
      <a href="{{ route('profile.edit') }}"><i class="fa-solid fa-user"></i> Profile</a>
      <hr>
      <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit" class="logout-btn"><i class="fa-solid fa-right-from-bracket"></i> Logout</button>
        {{-- <a href="{{ route('logout') }}" class="logout-btn"><i class="fa-solid fa-right-from-bracket"></i>
          Logout</a> --}}
      </form>
    </div>

  </div>

</div>