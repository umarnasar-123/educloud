<aside class="left-sidebar">
    <?php
    $userinfo = Session::get('userinfo');

    $gender=$userinfo->gender;
    $user_id = $userinfo->emp_id;


    ?>
    <!-- Sidebar scroll-->
    <div class="scroll-sidebar">
        <!-- User Profile-->
        <div class="user-profile">
            <div class="user-pro-body">

                <div><img src="{{ @getimagesize (url('/public/profile_images/'.$user_id.'.jpg')) ? (url('/public/profile_images/'.$user_id.'.jpg')) : (asset('/public/profile_images/avatar.png'))}}"
                                                              alt="user-img" class="img-circle"></div>
                <div class="dropdown">
                    <a href="javascript:void(0)" class="dropdown-toggle u-dropdown link hide-menu" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">{{$userinfo->emp_name}}<span class="caret"></span></a>
                    <div class="dropdown-menu animated flipInY">

                        <a href="javascript:void(0)" class="dropdown-item"><i class="ti-user"></i> My Profile</a>
                        <div class="dropdown-divider"></div>
                        <a href="{{route('logout')}}" class="dropdown-item"><i class="fa fa-power-off"></i> Logout</a>
                        <!-- text-->
                    </div>
                </div>
            </div>
        </div>
        <!-- Sidebar navigation-->
        <nav class="sidebar-nav">
            <ul id="sidebarnav">

                <li> <a class="waves-effect waves-dark" href="{{route('super-admin-dashboard')}}" aria-expanded="false"><i class="icon-speedometer"></i><span class="hide-menu">Dashboard</span></a></li>

                <li> <a class="has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false"><i class="icon-speedometer"></i><span class="hide-menu">Admission </span></a>
                    <ul aria-expanded="false" class="collapse">
                        <li><a href="{{route('hu-admission-dashboard')}}">Dashboard </a></li>
{{--                        <li><a href="eco-products.html">Products</a></li>--}}
{{--                        <li><a href="eco-products-detail.html">Products Details</a></li>--}}
{{--                        <li><a href="eco-products-edit.html">Products Edit</a></li>--}}
{{--                        <li><a href="eco-products-orders.html">Products Orders</a></li>--}}
{{--                        <li><a href="eco-products-cart.html">Products Cart</a></li>--}}
{{--                        <li><a href="eco-products-checkout.html">Products Cehckout</a></li>--}}
                    </ul>
                </li>
                <li> <a class="has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false"><i class="ti-layout-grid2"></i><span class="hide-menu">HR</span></a>
                    <ul aria-expanded="false" class="collapse">
                        <li><a href="{{route('hu-hr-dashboard')}}">Dashboard</a></li>
{{--                        <li><a href="app-chat.html">Chat app</a></li>--}}
{{--                        <li><a href="app-ticket.html">Support Ticket</a></li>--}}
{{--                        <li><a href="app-contact.html">Contact / Employee</a></li>--}}
{{--                        <li><a href="app-contact2.html">Contact Grid</a></li>--}}
{{--                        <li><a href="app-contact-detail.html">Contact Detail</a></li>--}}
                    </ul>
                </li>
                <li> <a class="has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false"><i class="ti-email"></i><span class="hide-menu">Accounts</span></a>
                    <ul aria-expanded="false" class="collapse">
                        <li><a href="app-email.html">Dashboard</a></li>
{{--                        <li><a href="app-email-detail.html">Mailbox Detail</a></li>--}}
{{--                        <li><a href="app-compose.html">Compose Mail</a></li>--}}
                    </ul>
                </li>

{{--                <li class="nav-small-cap">--- FORMS, TABLE &amp; WIDGETS</li>--}}
{{--                <li> <a class="has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false"><i class="ti-layout-media-right-alt"></i><span class="hide-menu">Forms</span></a>--}}
{{--                    <ul aria-expanded="false" class="collapse">--}}
{{--                        <li><a href="form-basic.html">Basic Forms</a></li>--}}
{{--                        <li><a href="form-layout.html">Form Layouts</a></li>--}}
{{--                        <li><a href="form-addons.html">Form Addons</a></li>--}}
{{--                        <li><a href="form-material.html">Form Material</a></li>--}}
{{--                        <li><a href="form-float-input.html">Floating Lable</a></li>--}}
{{--                        <li><a href="form-pickers.html">Form Pickers</a></li>--}}
{{--                        <li><a href="form-upload.html">File Upload</a></li>--}}
{{--                        <li><a href="form-mask.html">Form Mask</a></li>--}}
{{--                        <li><a href="form-validation.html">Form Validation</a></li>--}}
{{--                        <li><a href="form-dropzone.html">File Dropzone</a></li>--}}
{{--                        <li><a href="form-icheck.html">Icheck control</a></li>--}}
{{--                        <li><a href="form-img-cropper.html">Image Cropper</a></li>--}}
{{--                        <li><a href="form-bootstrapwysihtml5.html">HTML5 Editor</a></li>--}}
{{--                        <li><a href="form-typehead.html">Form Typehead</a></li>--}}
{{--                        <li><a href="form-wizard.html">Form Wizard</a></li>--}}
{{--                        <li><a href="form-xeditable.html">Xeditable Editor</a></li>--}}
{{--                        <li><a href="form-summernote.html">Summernote Editor</a></li>--}}
{{--                        <li><a href="form-tinymce.html">Tinymce Editor</a></li>--}}
{{--                    </ul>--}}
{{--                </li>--}}
{{--                <li> <a class="has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false"><i class="ti-layout-accordion-merged"></i><span class="hide-menu">Tables</span></a>--}}
{{--                    <ul aria-expanded="false" class="collapse">--}}
{{--                        <li><a href="table-basic.html">Basic Tables</a></li>--}}
{{--                        <li><a href="table-layout.html">Table Layouts</a></li>--}}
{{--                        <li><a href="table-data-table.html">Data Tables</a></li>--}}
{{--                        <li><a href="table-footable.html">Footable</a></li>--}}
{{--                        <li><a href="table-jsgrid.html">Js Grid Table</a></li>--}}
{{--                        <li><a href="table-responsive.html">Responsive Table</a></li>--}}
{{--                        <li><a href="table-bootstrap.html">Bootstrap Tables</a></li>--}}
{{--                        <li><a href="table-editable-table.html">Editable Table</a></li>--}}
{{--                    </ul>--}}
{{--                </li>--}}
{{--                <li> <a class="has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false"><i class="ti-settings"></i><span class="hide-menu">Widgets</span></a>--}}
{{--                    <ul aria-expanded="false" class="collapse">--}}
{{--                        <li><a href="widget-data.html">Data Widgets</a></li>--}}
{{--                        <li><a href="widget-apps.html">Apps Widgets</a></li>--}}
{{--                        <li><a href="widget-charts.html">Charts Widgets</a></li>--}}
{{--                    </ul>--}}
{{--                </li>--}}
{{--                <li class="nav-small-cap">--- EXTRA COMPONENTS</li>--}}
{{--                <li> <a class="has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false"><i class="ti-gallery"></i><span class="hide-menu">Page Layout</span></a>--}}
{{--                    <ul aria-expanded="false" class="collapse">--}}
{{--                        <li><a href="layout-single-column.html">1 Column</a></li>--}}
{{--                        <li><a href="layout-fix-header.html">Fix header</a></li>--}}
{{--                        <li><a href="layout-fix-sidebar.html">Fix sidebar</a></li>--}}
{{--                        <li><a href="layout-fix-header-sidebar.html">Fixe header &amp; Sidebar</a></li>--}}
{{--                        <li><a href="layout-boxed.html">Boxed Layout</a></li>--}}
{{--                        <li><a href="layout-logo-center.html">Logo in Center</a></li>--}}
{{--                    </ul>--}}
{{--                </li>--}}
{{--                <li> <a class="has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false"><i class="ti-files"></i><span class="hide-menu">Sample Pages <span class="badge badge-pill badge-info">25</span></span></a>--}}
{{--                    <ul aria-expanded="false" class="collapse">--}}
{{--                        <li><a href="starter-kit.html">Starter Kit</a></li>--}}
{{--                        <li><a href="pages-blank.html">Blank page</a></li>--}}
{{--                        <li><a href="javascript:void(0)" class="has-arrow">Authentication <span class="badge badge-pill badge-success pull-right">6</span></a>--}}
{{--                            <ul aria-expanded="false" class="collapse">--}}
{{--                                <li><a href="pages-login.html">Login 1</a></li>--}}
{{--                                <li><a href="pages-login-2.html">Login 2</a></li>--}}
{{--                                <li><a href="pages-register.html">Register</a></li>--}}
{{--                                <li><a href="pages-register2.html">Register 2</a></li>--}}
{{--                                <li><a href="pages-register3.html">Register 3</a></li>--}}
{{--                                <li><a href="pages-lockscreen.html">Lockscreen</a></li>--}}
{{--                                <li><a href="pages-recover-password.html">Recover password</a></li>--}}
{{--                            </ul>--}}
{{--                        </li>--}}
{{--                        <li><a href="pages-profile.html">Profile page</a></li>--}}
{{--                        <li><a href="pages-animation.html">Animation</a></li>--}}
{{--                        <li><a href="pages-fix-innersidebar.html">Sticky Left sidebar</a></li>--}}
{{--                        <li><a href="pages-fix-inner-right-sidebar.html">Sticky Right sidebar</a></li>--}}
{{--                        <li><a href="pages-invoice.html">Invoice</a></li>--}}
{{--                        <li><a href="pages-treeview.html">Treeview</a></li>--}}
{{--                        <li><a href="pages-utility-classes.html">Helper Classes</a></li>--}}
{{--                        <li><a href="pages-search-result.html">Search result</a></li>--}}
{{--                        <li><a href="pages-scroll.html">Scrollbar</a></li>--}}
{{--                        <li><a href="pages-pricing.html">Pricing</a></li>--}}
{{--                        <li><a href="pages-lightbox-popup.html">Lighbox popup</a></li>--}}
{{--                        <li><a href="pages-gallery.html">Gallery</a></li>--}}
{{--                        <li><a href="pages-faq.html">Faqs</a></li>--}}
{{--                        <li><a href="javascript:void(0)" class="has-arrow">Error Pages</a>--}}
{{--                            <ul aria-expanded="false" class="collapse">--}}
{{--                                <li><a href="pages-error-400.html">400</a></li>--}}
{{--                                <li><a href="pages-error-403.html">403</a></li>--}}
{{--                                <li><a href="pages-error-404.html">404</a></li>--}}
{{--                                <li><a href="pages-error-500.html">500</a></li>--}}
{{--                                <li><a href="pages-error-503.html">503</a></li>--}}
{{--                            </ul>--}}
{{--                        </li>--}}
{{--                    </ul>--}}
{{--                </li>--}}
{{--                <li> <a class="has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false"><i class="ti-pie-chart"></i><span class="hide-menu">Charts</span></a>--}}
{{--                    <ul aria-expanded="false" class="collapse">--}}
{{--                        <li><a href="chart-morris.html">Morris Chart</a></li>--}}
{{--                        <li><a href="chart-chartist.html">Chartis Chart</a></li>--}}
{{--                        <li><a href="chart-echart.html">Echarts</a></li>--}}
{{--                        <li><a href="chart-flot.html">Flot Chart</a></li>--}}
{{--                        <li><a href="chart-knob.html">Knob Chart</a></li>--}}
{{--                        <li><a href="chart-chart-js.html">Chartjs</a></li>--}}
{{--                        <li><a href="chart-sparkline.html">Sparkline Chart</a></li>--}}
{{--                        <li><a href="chart-extra-chart.html">Extra chart</a></li>--}}
{{--                        <li><a href="chart-peity.html">Peity Charts</a></li>--}}
{{--                    </ul>--}}
{{--                </li>--}}
{{--                <li> <a class="has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false"><i class="ti-light-bulb"></i><span class="hide-menu">Icons</span></a>--}}
{{--                    <ul aria-expanded="false" class="collapse">--}}
{{--                        <li><a href="icon-material.html">Material Icons</a></li>--}}
{{--                        <li><a href="icon-fontawesome.html">Fontawesome Icons</a></li>--}}
{{--                        <li><a href="icon-themify.html">Themify Icons</a></li>--}}
{{--                        <li><a href="icon-weather.html">Weather Icons</a></li>--}}
{{--                        <li><a href="icon-simple-lineicon.html">Simple Line icons</a></li>--}}
{{--                        <li><a href="icon-flag.html">Flag Icons</a></li>--}}
{{--                        <li><a href="icon-iconmind.html">Mind Icons</a></li>--}}
{{--                    </ul>--}}
{{--                </li>--}}
{{--                <li> <a class="has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false"><i class="ti-location-pin"></i><span class="hide-menu">Maps</span></a>--}}
{{--                    <ul aria-expanded="false" class="collapse">--}}
{{--                        <li><a href="map-google.html">Google Maps</a></li>--}}
{{--                        <li><a href="map-vector.html">Vector Maps</a></li>--}}
{{--                    </ul>--}}
{{--                </li>--}}
{{--                <li> <a class="has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false"><i class="ti-align-left"></i><span class="hide-menu">Multi level dd</span></a>--}}
{{--                    <ul aria-expanded="false" class="collapse">--}}
{{--                        <li><a href="javascript:void(0)">item 1.1</a></li>--}}
{{--                        <li><a href="javascript:void(0)">item 1.2</a></li>--}}
{{--                        <li> <a class="has-arrow" href="javascript:void(0)" aria-expanded="false">Menu 1.3</a>--}}
{{--                            <ul aria-expanded="false" class="collapse">--}}
{{--                                <li><a href="javascript:void(0)">item 1.3.1</a></li>--}}
{{--                                <li><a href="javascript:void(0)">item 1.3.2</a></li>--}}
{{--                                <li><a href="javascript:void(0)">item 1.3.3</a></li>--}}
{{--                                <li><a href="javascript:void(0)">item 1.3.4</a></li>--}}
{{--                            </ul>--}}
{{--                        </li>--}}
{{--                        <li><a href="javascript:void(0)">item 1.4</a></li>--}}
{{--                    </ul>--}}
{{--                </li>--}}
{{--                <li class="nav-small-cap">--- SUPPORT</li>--}}
                <li> <a class="waves-effect waves-dark" href="{{route('logout')}}" aria-expanded="false"><i class="far fa-circle text-success"></i><span class="hide-menu">Log Out</span></a></li>
            </ul>
        </nav>
        <!-- End Sidebar navigation -->
    </div>
    <!-- End Sidebar scroll-->
</aside>
