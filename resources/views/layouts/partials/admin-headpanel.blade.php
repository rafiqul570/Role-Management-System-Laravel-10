   <!-- ########## START: HEAD PANEL ########## -->
    <div class="sl-header">
      <div class="sl-header-left">
        <div class="navicon-left hidden-md-down"><a id="btnLeftMenu" href=""><i class="icon ion-navicon-round"></i></a></div>
        <div class="navicon-left hidden-lg-up"><a id="btnLeftMenuMobile" href=""><i class="icon ion-navicon-round"></i></a></div>
      </div><!-- sl-header-left -->
      <div class="sl-header-right">
        <nav class="nav">
          <div class="dropdown">
            <a href="" class="nav-link nav-link-profile" data-toggle="dropdown">
              <span class="logged-name">{{ Auth::user()->name }}</span>
              
            </a>
            <div class="dropdown-menu dropdown-menu-header wd-200 bg-dark">
              <ul class="list-unstyled user-profile-nav">
                
                <li><a href="{{route('profile.edit')}}"><i class="icon ion-ios-person-outline"></i> 
                  {{ __('Profile') }}
                </a></li>
                
                
                <!-- Authentication -->
                <form method="POST" action="{{ route('logout') }}">
                <li>
                  @csrf
                  <a href="route('logout')"
                    onclick="event.preventDefault();
                    this.closest('form').submit();"><i class="icon ion-power"></i> Sign Out</a>
                </li>
                </form>

              </ul>
            </div><!-- dropdown-menu -->
          </div><!-- dropdown -->
        </nav>
        <div class="navicon-right">
          
        </div><!-- navicon-right -->
      </div><!-- sl-header-right -->
    </div><!-- sl-header -->
  <!-- ########## END: HEAD PANEL ########## -->