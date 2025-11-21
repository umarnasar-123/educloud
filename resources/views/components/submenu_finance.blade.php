
<ul aria-expanded="false"  class="collapse last_ul">

    @if(isset($menu))
        @foreach($menu as $submenu)
            @if(Auth::user()->is_admin == "Y")
                <li class="ib-hr last_li">

                    @if (isset($submenu->submenu))
                        <a  href="javascript:void(0)" onclick="changeRoute('{{isset($submenu->url) ? url($submenu->url):'#'}}','{{$submenu->slug."-list"}}')">{{$submenu->responsibility}}</a>
                    @else
                        <a href="javascript:void(0)" onclick="changeRoute('{{isset($submenu->url) ? url($submenu->url):'#'}}','{{$submenu->slug."-list"}}')</a>
                        @endif
                    @if (isset($submenu->subMenuModule))
                        @include('components/submenu_finance', ['menu' => $submenu->subMenuModule])
                    @endif
                </li>
            @else
                @can( $submenu->slug."-list")
                    <li class="ib-hr last_li">

                        @if (isset($submenu->submenu))
                            <a  href="javascript:void(0)" onclick="changeRoute('{{isset($submenu->url) ? url($submenu->url):'#'}}','{{$submenu->slug."-list"}}')">{{$submenu->responsibility}}</a>
                        @else
                            <a href="javascript:void(0)" onclick="changeRoute('{{isset($submenu->url) ? url($submenu->url):'#'}}','{{$submenu->slug."-list"}}')></a>
                        @endif
                    @if (isset($submenu->subMenuModule))
                        @include('components/submenu_finance', ['menu' => $submenu->subMenuModule])
                    @endif
                </li>
            @endcan
            @endif


        @endforeach
    @endif
</ul>
