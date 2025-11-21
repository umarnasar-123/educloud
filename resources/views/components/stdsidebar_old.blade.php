<?php
$userinfo = Session::get('userinfo');
//dd($userinfo);

$ishod = Session::get('ishod');
$report_to = Session::get('report_to');
//dd($report_to);
$verticalMenuData = \App\Models\WebMenu::where('is_menu','Y')->whereNull('child_page_no')->with('submenu','submenu.subMenuModule','submenu.modulePermission')->orderBy('menu_order','ASC')->get();

?>

<aside class="left-sidebar">
    <!-- Sidebar scroll-->
    <div class="scroll-sidebar">
        <!-- Sidebar navigation-->
        <nav class="sidebar-nav">
            <ul id="sidebarnav">
                <ul aria-expanded="false" class="collapse">
                    <li><a href="javascript:void(0)"><i class="ti-wallet"></i> My Balance</a></li>
                    <li><a href="javascript:void(0)"><i class="ti-email"></i> Inbox</a></li>
                    <li><a href="javascript:void(0)"><i class="ti-settings"></i> Account Setting</a></li>
{{--                    <li><a href="{{url('logout')}}"><i class="fa fa-power-off"></i> Logout</a></li>--}}
                </ul>
                </li>


                {{-- Foreach menu item starts --}}
                @if($verticalMenuData)
                    @foreach($verticalMenuData as $menu)


                            @can( $menu->slug."-list")
                                <li class="{{($loop->iteration >= 10 ) ? 'right-side' : ''}}">
                                    <a class="has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false">
                                        <span class="hide-menu">{{$menu->responsibility}}</span>
                                    </a>
                                    @if(isset($menu->submenu))
                                        @include('components/submenu', ['menu' => $menu->submenu])
                                    @endif
                                </li>

                            @endcan



                    @endforeach
                @endif
                {{-- Foreach menu item ends --}}


            </ul>
        </nav>
        <!-- End Sidebar navigation -->
    </div>
    <!-- End Sidebar scroll-->
</aside>

<script>
    function changeRoute(url,permission) {
        if(url != "#"){
            var CSRF_TOKEN = $('meta[name="csrf-token"]').attr('content');

            $.ajax({
                type: 'POST',
                url: '/set_page_permission_session',
                data: {_token: CSRF_TOKEN,'permission':permission},
            })
                .done(function(data){
                    // show the response
                    if(data == "session created"){
                        window.location.href = url;
                    }
                })
                .fail(function() {
                    // just in case posting your form failed
                    alert( "Posting failed." );
                });
            // to prevent refreshing the whole page page
            return false;
        }
    }
</script>
