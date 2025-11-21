
<ul aria-expanded="false"  class="collapse">

    @if(isset($menu))
        @foreach($menu as $submenu)
            @if(Auth::user()->is_admin == "Y")
                <li class="ib-hr">

                    @if (isset($submenu->submenu))
                        <a  href="javascript:void(0)" onclick="changeRoute('{{isset($submenu->url) ? url($submenu->url):'#'}}','{{$submenu->slug."-list"}}')" class="has-arrow">{{$submenu->responsibility}}</a>
                    @else
                        <a href="javascript:void(0)" onclick="changeRoute('{{isset($submenu->url) ? url($submenu->url):'#'}}','{{$submenu->slug."-list"}}')</a>
                        @endif
                    @if (isset($submenu->subMenuModule))
                        @include('components/submenu', ['menu' => $submenu->subMenuModule])
                    @endif
                </li>
            @else
                @can( $submenu->slug."-list")
                    <li class="ib-hr">

                        @if (isset($submenu->submenu))
                            <a  href="javascript:void(0)" onclick="changeRoute('{{isset($submenu->url) ? url($submenu->url):'#'}}','{{$submenu->slug."-list"}}')" class="has-arrow">{{$submenu->responsibility}}</a>
                        @else
                            <a href="javascript:void(0)" onclick="changeRoute('{{isset($submenu->url) ? url($submenu->url):'#'}}','{{$submenu->slug."-list"}}')</a>
                        @endif
                    @if (isset($submenu->subMenuModule))
                        @include('components/submenu', ['menu' => $submenu->subMenuModule])
                    @endif
                </li>
            @endcan
            @endif


        @endforeach
    @endif
</ul>
