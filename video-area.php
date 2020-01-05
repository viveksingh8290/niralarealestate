        <div class="video-area v1">
            <div class="video-container">
                <div class="overlay op-1"></div>
                <div id="video-wrapper" style="background-image: url(<?php echo $GLOBALS['site_url']; ?>/images/header/home-video-bg.jpg)"> </div>
                <a class="player" data-property="{videoURL:'https://youtu.be/0mvtN_mpp0M'}"></a>
                <div class="container video-content">
                    <div class="row">
                    <div class="col-md-12">
                        <div class="hero-slider-item">
                            <div class="row">
                                <div class="col-xl-6 col-lg-6 col-md-12 col-12">
                                    <div class="header-text v2">
                                        <span>Click or call we do it all </span>
                                        <h1>Find Properties that make you money</h1>
                                        <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Eligendi quia fugiat ea adipisci earum repudiandae, corporis culpa esse distinctio consequuntur?</p>
                                        <?php 
                                            if(isset($_SESSION['success_msg']))
                                            {
                                                echo "<div class='successMsg' style='background-color: green'><p class='text-center'>".$_SESSION['success_msg']."</p></div>";
                                                unset($_SESSION['success_msg']);
                                            }elseif(isset($_SESSION['error_msg']))
                                            {
                                                echo "<div class='errorMsg' style='background-color: red'><p class='text-center'>".$_SESSION['error_msg']."</p></div>";
                                                unset($_SESSION['error_msg']);
                                            }
                                        ?> 
                                    </div>
                                </div>
                                <div class="col-xl-4 offset-xl-2 col-lg-5 offset-lg-1 col-md-12">
                                    <div class="hero-slider-info">
                                        <form class="hero__form v3 filter listing-filter" action="<?php echo $GLOBALS['site_url']; ?>/updateRecord.php" method="post">
                                            <h4>Request For Free Site Visit</h4>
                                            <div class="row">
                                                <div class="col-md-12 col-md-4 col-sm-6 mb-3">
                                                    <input type="text" name="name" id="name" placeholder="Name..">
                                                </div>
                                                <div class="col-lg-12 col-md-4 col-sm-6 mb-3">
                                                    <input type="text" name="email" id="email" placeholder="Email..">
                                                </div>
                                                <div class="col-lg-12 col-md-4 col-sm-6 mb-3">
                                                    <input type="text" name="phone" id="phone" placeholder="Phone..">
                                                </div>
                                                <div class="col-lg-12 col-md-4 col-sm-6 mb-3">
                                                    <input type="text" name="interest" id="interest" placeholder="Interested in..">
                                                </div>
                                                <div class="col-sm-12">
                                                    <div class="search_btn">
                                                        <input type="submit" name="banner_form" id="banner_form" value="I am Interested">
                                                    </div>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                </div>
            </div>
        </div>