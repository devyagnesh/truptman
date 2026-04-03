<div class="yaybar yay-hide-to-small yay-shrink yay-gestures rui-yaybar">
    <div class="yay-wrap-menu">
        <div class="yaybar-wrap">
            <ul>
                <li class="{{ request()->routeIs('dashboard') ? 'yay-item-active' : '' }}">
                    <a href="{{ route('dashboard') }}">
                        <span class="yay-icon"><span data-feather="home"
                            class="rui-icon rui-icon-stroke-1_5"></span></span>
                        <span>Dashboard</span> <span class="rui-yaybar-circle"></span>
                    </a>
                </li>
                <li class="yay-label">Masters</li>
                <li class="{{ request()->routeIs('categories.*') ? 'yay-item-active' : '' }}">
                    <a href="{{ route('categories.index') }}">
                        <span class="yay-icon"><span data-feather="tag"
                            class="rui-icon rui-icon-stroke-1_5"></span></span>
                        <span>Category</span> <span class="rui-yaybar-circle"></span>
                    </a>
                </li>
                <li class="{{ request()->routeIs('tags.*') ? 'yay-item-active' : '' }}">
                    <a href="{{ route('tags.index') }}">
                        <span class="yay-icon"><span data-feather="list"
                            class="rui-icon rui-icon-stroke-1_5"></span></span>
                        <span>Tag</span> <span class="rui-yaybar-circle"></span>
                    </a>
                </li>
                <li class="{{ request()->routeIs('posts.*') ? 'yay-item-active' : '' }}">
                    <a href="{{ route('posts.index') }}">
                        <span class="yay-icon"><span data-feather="file-text"
                            class="rui-icon rui-icon-stroke-1_5"></span></span>
                        <span>Posts</span> <span class="rui-yaybar-circle"></span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('blog.index') }}" target="_blank" rel="noopener noreferrer">
                        <span class="yay-icon"><span data-feather="external-link"
                            class="rui-icon rui-icon-stroke-1_5"></span></span>
                        <span>Public blog</span> <span class="rui-yaybar-circle"></span>
                    </a>
                </li>
            </ul>
        </div>
    </div>
    <div class="rui-yaybar-icons">
        <div class="row no-gutters justify-content-around">
            <div class="col-auto">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-custom-round" title="Logout">
                        <span data-feather="log-out" class="rui-icon"></span>
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
