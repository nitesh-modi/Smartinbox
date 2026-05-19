<!doctype html>
<html lang="en">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?= base_url();?>assets/css/landing_page.css" rel="stylesheet">
    <link rel="icon" type="image/x-icon" href="<?= base_url().(isset($domainSellingData[0]['page_favicon']) ? $domainSellingData[0]['page_favicon']: 'assets/images/favicon.png') ?>">

    <title><?= (isset($domainSellingData[0]['page_title']) ? $domainSellingData[0]['page_title']: ''); ?></title>
</head>

<body>
    <div class="be_main_wrap">
        <div class="be_main_wrap_gredient"></div>
        <div class="be_header_wrap">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-md-6 col-6">
                        <div class="be_header_logo">
                            <img src="<?= base_url().(isset($domainSellingData[0]['page_logo']) ? $domainSellingData[0]['page_logo']: 'assets/images/logo.png') ?>" alt="logo">
                        </div>
                    </div>
                    <div class="col-md-6 col-6">
                        <div class="be_header_menu">
                            <ul class=" d-flex flex-wrap align-items-center justify-content-end">
                                <li>
                                    <a href="https://www.namesilo.com/domain/search-domains" class="be_menu_item">Hosting</a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="be_banner_wrap text-center">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-md-12">
                        <h2 class="be_banner_ttl1">I would like to</h2>
                        <h2 class="be_banner_ttl2">Search Domains</h2>
                        <form method="get">
                            <div class="be_banner_search_wrap">
                                <input type="text" class="be_banner_search_input search_domain" name="search-domains" placeholder="Search Here" value="<?= ((isset($domainName) && !empty($domainName))? $domainName :'');?>">
                                <input type="submit" class="be_banner_search_btn" value="Search">
                                <!-- <span class="be_banner_search_btn">
                                    Search
                                </span> -->
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <?php 
            if(isset($domainData) && !empty($domainData)){
        ?>
            <div class="be_domainList">
                <div class="container">
                    <div class="row align-items-center">
                        <div class="col-md-12">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>Domain</th>
                                        <th>Price</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    <?php 
                                        foreach ($domainData as $key => $value) {
                                    ?>
                                            <tr>
                                                <th><?= $value['domain'];?></th>
                                                <th><?= $value['register_price'];?> USD</th>
                                                <th><a href="<?= $value['buy_link'];?>" class="be_btn btn50" target="_blank">Buy</a></th>
                                            </tr>                                
                                    <?php 
                                        }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        <?php 
            }
        ?>
        <div class="be_domain_option">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-md-12">
                        <div class="be_heading_wrap">
                            <h4 class="be_heading_top">domains buying Options</h4>
                            <h2 class="be_heading_btm">There are many ways to get the domain you want.</h2>
                        </div>
                    </div>
                </div>
              
                    <div class="row justify-content-center">
                        <div class="col-lg-6 col-md-6">
                            <div class="be_domain_option_box">
                                <div class="be_dpb_img">
                                    <svg xmlns="http://www.w3.org/2000/svg" version="1.1" xmlns:xlink="http://www.w3.org/1999/xlink" width="512" height="512" x="0" y="0" viewBox="0 0 20 20" xml:space="preserve"><g><clipPath id="a"><path d="M0 0h20v20H0z" fill="#000000" opacity="1" data-original="#000000"></path></clipPath><g fill="#000" clip-path="url(#a)"><path fill-rule="evenodd" d="M13.903 8c.06.629.097 1.292.097 2a1 1 0 0 1-2 0c0-.713-.039-1.378-.105-2H8.092c-.139 1.33-.14 2.67-.004 4H10a1 1 0 0 1 0 2H8.416c.469 2.08 1.202 3.41 1.585 4 0 0 .789.013.926.002a1.008 1.008 0 0 1 1.07.925 1 1 0 0 1-.924 1.07C10.979 20.004 10 20 10 20 4.486 20 0 15.514 0 10 0 4.485 4.486 0 10 0s10 4.485 10 10c0 .379-.036.749-.079 1.116a1.001 1.001 0 0 1-1.987-.233c.035-.291.066-.583.066-.883 0-.692-.098-1.36-.263-2zM9.988 2.036c-.386.606-1.1 1.931-1.564 3.964h3.137c-.466-2.033-1.185-3.358-1.573-3.964zM2.263 12h3.819a21.604 21.604 0 0 1-.095-1.996c0-.67.033-1.338.096-2.004h-3.82A7.946 7.946 0 0 0 2 10a7.96 7.96 0 0 0 .263 2zm.819 2a8.031 8.031 0 0 0 4.437 3.601A16.293 16.293 0 0 1 6.371 14zm3.291-8a16.235 16.235 0 0 1 1.15-3.603A8.03 8.03 0 0 0 3.082 6zm7.239 0h3.305a8.029 8.029 0 0 0-4.465-3.612A16.128 16.128 0 0 1 13.612 6z" clip-rule="evenodd" fill="#000000" opacity="1" data-original="#000000"></path><path d="m15.223 18.945-2.55-5.61a.5.5 0 0 1 .662-.662l5.61 2.55a.5.5 0 0 1 .017.903l-1.742.87a.5.5 0 0 0-.223.224l-.871 1.742a.5.5 0 0 1-.903-.017z" fill="#000000" opacity="1" data-original="#000000"></path></g></g>
                                    </svg>
                                </div>
                                <div class="be_dpb_content">
                                    <h4>CHECK DOMAIN AVAILABILITY</h4>
                                    <p>Check whether a Domain Name is available for <br> registration or not via our
                                        Domain Search Tool.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6 col-md-6">
                            <div class="be_domain_option_box">
                                <div class="be_dpb_img">
                                   <svg xmlns="http://www.w3.org/2000/svg" version="1.1" xmlns:xlink="http://www.w3.org/1999/xlink" width="512" height="512" x="0" y="0" viewBox="0 0 32 32" xml:space="preserve"><g><path d="M17.589 23.83c-1.027 0-1.979-.464-2.61-1.273s-.852-1.846-.602-2.842l.903-3.612a2.997 2.997 0 0 1 2.91-2.272h3.571l-.888 7.1a3.316 3.316 0 0 1-3.285 2.9zm.602-8c-.459 0-.858.312-.971.759l-.903 3.611c-.099.396-.012.805.238 1.125a1.313 1.313 0 0 0 2.335-.643l.606-4.852H18.19z"  opacity="1" data-original="#000000"></path><path d="M22.629 23.83a3.647 3.647 0 0 1-3.62-4.101l.737-5.898h5.766l.738 5.898a3.649 3.649 0 0 1-3.621 4.101zm-1.117-8-.519 4.146c-.06.477.083.937.4 1.296.635.719 1.837.719 2.472 0 .317-.359.46-.82.4-1.296l-.52-4.146h-2.234z" fill="#000000" opacity="1" data-original="#000000"></path><path d="M27.67 23.83a3.316 3.316 0 0 1-3.285-2.9l-.889-7.1h3.572c1.378 0 2.575.935 2.909 2.271l.904 3.613c.25.996.03 2.032-.602 2.842s-1.583 1.273-2.61 1.273zm-1.908-8 .607 4.852a1.313 1.313 0 0 0 2.335.643 1.3 1.3 0 0 0 .238-1.124l-.904-3.613a1 1 0 0 0-.97-.758h-1.307z" fill="#000000" opacity="1" data-original="#000000"></path><path d="M26.23 31.019h-7.202a4.003 4.003 0 0 1-3.97-4.498l.579-4.627 1.984.248-.579 4.627a1.98 1.98 0 0 0 .485 1.572c.386.437.918.677 1.5.677h7.202c.582 0 1.114-.24 1.5-.677.385-.437.558-.995.485-1.572l-.579-4.627 1.984-.248.579 4.627a4.003 4.003 0 0 1-3.97 4.498zM12.298 13c-3.309 0-6-2.691-6-6s2.691-6 6-6 6 2.691 6 6-2.691 6-6 6zm0-10c-2.206 0-4 1.794-4 4s1.794 4 4 4 4-1.794 4-4-1.794-4-4-4z" fill="#000000" opacity="1" data-original="#000000"></path><path d="M4.275 30.919c-1.762-.361-2.978-1.998-2.978-3.797V22.33c0-5.492 3.889-10.383 9.319-11.202a10.99 10.99 0 0 1 9.141 2.79L18.4 15.387a8.974 8.974 0 0 0-6.728-2.363c-4.772.326-8.374 4.503-8.374 9.286v4.823c0 .882.6 1.701 1.47 1.845a1.772 1.772 0 0 0 2.069-1.745V22.75a1 1 0 0 1 2 0v4.483a3.776 3.776 0 0 1-4.562 3.688z" fill="#000000" opacity="1" data-original="#000000"></path><path d="M12.8 31H5.183v-2H12.8a1 1 0 0 1 0 2z" fill="#000000" opacity="1" data-original="#000000"></path></g></svg>
                                </div>
                                <div class="be_dpb_content">
                                    <h4>FIND DOMAIN OWNER & INFO</h4>
                                    <p>Use the WHOIS Information tool to find out a domain's <br> owner, location, ip
                                        and other information.</p>
                                </div>
                            </div>
                        </div>
                    </div>
               
            </div>
        </div>



        <div class="be_how_works">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-md-12">
                        <div class="be_heading_wrap">
                            <h4 class="be_heading_top">How it works</h4>
                            <h2 class="be_heading_btm">Buying domains in 3 easy steps</h2>
                        </div>
                    </div>
                </div>


                <div class="row">
                    <div class="col-lg-4 col-md-6 mx-auto  rt-mb-30">
                        <div class="rt-single-icon-box  icon-center text-center rt-bgtransparent">
                            <div class="icon-thumb">
                                <img src="<?= base_url();?>assets/images/landing_page/vector1.png" alt="box-icon" draggable="false">
                            </div>
                            <div class="iconbox-content">
                                <h5 class="f-size-24 rt-semiblod rt-mb-15">Search Domain</h5>
                                <p class="line-height-34 rt-light3 rt-mb-0 section-p-content">Use our search and
                                    look for the
                                    domain you want in our  
                                    Saldom database</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 mx-auto rt-mb-30">
                        <div class="rt-single-icon-box  icon-center text-center rt-bgtransparent">
                            <div class="icon-thumb">
                                <img src="<?= base_url();?>assets/images/landing_page/vector2.png" alt="box-icon" draggable="false">
                            </div>
                            <div class="iconbox-content">
                                <h5 class="f-size-24 rt-semiblod rt-mb-15">Compare And Buy</h5>
                                <p class="line-height-34 rt-light3 rt-mb-0 section-p-content">Once you find a
                                    domain that suits your needs, you can buy it easily and securely!</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 mx-auto rt-mb-30">
                        <div class="rt-single-icon-box  icon-center text-center rt-bgtransparent">
                            <div class="icon-thumb">
                                <img src="<?= base_url();?>assets/images/landing_page/vector3.png" alt="box-icon" draggable="false">
                            </div>
                            <div class="iconbox-content">
                                <h5 class="f-size-24 rt-semiblod rt-mb-15">Get Domain</h5>
                                <p class="line-height-34 rt-light3 rt-mb-0 section-p-content">Congratulations!
                                    You can now make full use of your new domain name!</p>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>

        <div class="be_footer_bottom">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12 text-center copy-right-text">
                        Copyright © 2025.All Rights Reserved By <a href="index.php" class="primary-color"
                            style="cursor: text;"> <?=SITENAME ;?></a>
                    </div><!-- /.col-lg-12 -->
                </div><!-- /.row -->
            </div><!-- /.container -->
        </div>


    </div>


    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="<?= base_url();?>assets/js/custom.js"></script>

</body>

</html>