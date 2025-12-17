<!-- ########## START: LEFT PANEL ########## -->
    <div class="sl-logo pl-5"><span class=" logged-name text-light mr-3"> Portfolio</span></div>
    <div class="sl-sideleft">
      <div class="sl-sideleft-menu">
        <a href="{{route('admin.dashboard')}}" class="sl-menu-link active">
          <div class="sl-menu-item">
            <i class="menu-item-icon icon ion-ios-home-outline tx-22"></i>
            <span class="menu-item-label">Dashboard</span>
          </div><!-- menu-item -->
        </a><!-- sl-menu-link -->
         
         <!-- Chech role admin laravel -->
         @if(auth()->check() && auth()->user()->role === 'admin')
                
      
         <a href="{{route('home')}}" target="_blank" class="sl-menu-link">
          <div class="sl-menu-item">
            <span class="menu-item-label">Visite Site</span>
          </div>
        </a>

        <a href="#" class="sl-menu-link">
          <div class="sl-menu-item">
            <span class="menu-item-label">Category</span>
            <i class="menu-item-arrow fa fa-angle-down"></i>
          </div>
        </a>
        <ul class="sl-menu-sub nav flex-column">
          <li class="nav-item"><a href="{{route('admin.category.create')}}" class="nav-link">Add Category</a></li>
          <li class="nav-item"><a href="{{route('admin.category.index')}}" class="nav-link">All Category</a></li>
        </ul>

        <a href="#" class="sl-menu-link">
          <div class="sl-menu-item">
            <span class="menu-item-label">Post</span>
            <i class="menu-item-arrow fa fa-angle-down"></i>
          </div>
        </a>
        <ul class="sl-menu-sub nav flex-column">
          <li class="nav-item"><a href="{{route('admin.post.create')}}" class="nav-link">Add New Post</a></li>
          <li class="nav-item"><a href="{{route('admin.post.index')}}" class="nav-link">All Post</a></li>
        </ul>

        <a href="#" class="sl-menu-link">
          <div class="sl-menu-item">
            <span class="menu-item-label">Projects</span>
            <i class="menu-item-arrow fa fa-angle-down"></i>
          </div>
        </a>
        <ul class="sl-menu-sub nav flex-column">
          <li class="nav-item"><a href="{{route('admin.projects.create')}}" class="nav-link">Add New Project</a></li>
          <li class="nav-item"><a href="{{route('admin.projects.index')}}" class="nav-link">All Project</a></li>
        </ul>

        <a href="{{route('admin.contact.index')}}" class="sl-menu-link">
          <div class="sl-menu-item">
            <span class="menu-item-label">All Contact</span>
          </div>
        </a>
          
        @endif

      </div><!-- sl-sideleft-menu -->
      <br>
    </div><!-- sl-sideleft -->
    <!-- ########## END: LEFT PANEL ########## -->