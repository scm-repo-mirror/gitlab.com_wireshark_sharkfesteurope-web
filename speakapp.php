<?php include "header.php"; ?>

    <!-- Content area -->
    <div class="content-area">

        <!-- PAGE BLOG -->
        <section class="page-section with-sidebar sidebar-right">
        <div class="container">
        <div class="row">

        <!-- Content -->
        <section id="content speakapp" class="content col-sm-8 col-md-9">

            <article class="post-wrap" data-animation="fadeInUp" data-animation-delay="100">
                <!--<div class="post-media">
                    
                    <img src="assets/img/sf08.jpg" alt=""/>
                </div>-->
                <div class="post-header">
                    <h2 class="post-title">SharkFest'17 Europe Speaker Page</h2>
                    <div class="post-meta">
                        
                        
                    </div>
                </div>
                <div class="post-body">
                    <div class="post-excerpt">

                        <p>We look forward to welcoming you to <strong>SharkFest'17 Europe</strong> as a speaker. Please complete the form below to indicate your interest and proposed presentation subject matter.</p>

                        <h2 class="post-title2"><strong>Submission Guidelines</strong></h2>
                        <ul id="speakerList">             
                            <li>Presentations and workshops accepted for this conference are Wireshark-centric, of an educational nature, and include content that is Wireshark-specific.</li>
                            <li>Speakers are encouraged to submit sessions matching their expertise and the list of polled attendee preferences.</li>
                            <li>Presentations may be in lecture-only format, lab-based format, or any format that meets your presentation preferences and fits within an allotted presentation time frame.</li>
                            <li>Lecture-based presentations are expected to be approximately 75 minutes long (including 15 minutes of Q&A).  Sessions can be extended to cover back-to-back time slots to accommodate the speaker and ensure that the entire content of a presentation is delivered in an unhurried and complete manner.</li>
                            <li> Lab-based presentations can range from one session length to a full-day time frame as needed.</li>
                            <li>Please note that duplicate sessions are weeded out.  Should we receive multiple submissions with the same topic, we will contact the duplicate submitter(s) and ask for a revised or alternate topic.</li>              
                        </ul>
                            

                        <!--<h2 class="post-title2"><strong>Topics of Interest</strong></h2>
                        <p id="speakerP">We polled previous SharkFest attendees for their topics of interest. The following items were requested most frequently:

                        <center><img src="assets/img/topicanalysis2.png"></center> -->

                        <h2 class="post-title2"><strong>Your Details</strong></h2>
    <div class="container">
        <form id="form_923064" class="appnitro"  method="post" action="/speaker.php">                                    
            <ul>
                   <li id="speakerLi"> 
        <label class="fName" for="fName">First Name* </label>
        
            <input id="fName" required name="fName" data-toggle="tooltip" class="speakerForm" type="text" title="First Name is Required" maxlength="55" value=""/> 
        </li>
        <li id="speakerLi">
        <label class="lName" for="lName">Last Name* </label>
        
            <input id="lName" required name="lName" data-toggle="tooltip" class="speakerForm" type="text" title="Last Name is Required" maxlength="55" value=""/> 
        </li>
        <li id="speakerLi">
        <label class="email" for="email">Email Address* </label>
        
            <input id="email" required name="email" data-toggle="tooltip" class="speakerForm" type="text" title="Email is Required" maxlength="55" value=""/> 
        </li>
        <li id="speakerLi">
        <label class="cell" for="cell">Cell Phone* (Include Country Code if Outside the U.S.) </label>
        
            <input id="cell" required name="cell" class="speakerForm" type="text" maxlength="15" value=""/> 
         
        </li>       <li id="speakerLi">
        <label class="description" for="company">Company/Organization Name* </label>
        
            <input id="company" required name="company" class="speakerForm" type="text" maxlength="30" value=""/> 
        
        </li>       <li id="speakerLi">
        <label class="title" for="title">Title/Job Role* </label>
         
            <input id="title" required name="title" class="speakerForm" type="text" maxlength="30" value=""/> 
         
        </li>       <li id="speakerLi">
        <label class="description" for="address">Street Address* </label>
         
            <input id="address" required name="address" class="speakerForm" type="text" maxlength="50" value=""/> 
         
        </li>       <li id="speakerLi">
        <label class="description" for="address2">Street Address </label>
         
            <input id="address2" required name="address2" class="speakerForm" type="text" maxlength="50" value=""/> 
          
        </li>       <li  id="speakerLi" >
        <label class="description" for="city">City* </label>
        
            <input id="city" required name="city" class="speakerForm" type="text" maxlength="30" value=""/> 
         
        </li>       <li  id="speakerLi">
        <label class="description" for="state">State/Province* </label>
        
            <input id="state" required name="state" class="speakerForm" type="text" maxlength="20" value=""/> 
        
        </li>       <li id="speakerLi">
        <label class="description" for="zip">Postal Code* </label>
        
            <input id="zip" required name="zip" class="speakerForm" type="text" maxlength="10" value=""/> 
        
        </li>       <li id="speakerLi">
        <label class="shirtSize" for="shirt">Shirt Size* </label>
        <br>
        <select class="element select medium" id="shirt" required name="shirt"> 
            <option value="" selected="selected"></option>
<option value="small" >Small</option>
<option value="medium" >Medium</option>
<option value="large" >Large</option>
<option value="xl" >XL</option>
<option value="xxl" >XXL</option>

        </select>
        
        </li>       
            
                   
            </ul>
        
    
                        
            <h2 class="post-title2"><strong>Biography</strong></h2>

                <p>Please include a short description of yourself, your work history, your interests, and your relation to Wireshark, Open Source development, security, troubleshooting, etc.</p>

                <li id="speakerLi">
                    <label class="description" for="bio">Short Biography (1,000 Characters Maximum)* </label> <br>
         
                    <textarea id="bio" required name="bio" class="speakerForm" type="text" maxlength="1000" value=""></textarea>
          
                </li>
            <h2 class="post-title2"><strong>Presentation Information</strong></h2>
            <ul>
                <li id="speakerLi">
                    <label class="description" for="preTitle">Title* </label>
                    <input id="preTitle" required name="preTitle" class="speakerForm" type="text" maxlength="100" value=""/> 
                </li>
                <li id="speakerLi">
                    <label class="description" for="subTitle">Subtitle </label>
                    <input id="subTitle" required name="subTitle" class="speakerForm" type="text" maxlength="100" value=""/> 
                </li> 
                 <li id="speakerLi">
                    <label class="shirtSize" required for="format">Presentation Format* </label>
                    <br>
                    <select class="element select medium" id="format" name="format"> 
                        <option value="" selected="selected"></option>
                        <option value="presentation">Presentation</option>
                        <option value="hands-on" >Hands-On Lab</option>
                    </select>  
                </li>
            </ul>
                <li id="speakerLi">
                    <label class="description" for="abstract">Presentation Abstract (1,000 Characters Maximum)* </label>
                    <br>
                    <textarea id="abstract" required name="abstract" class="speakerForm" type="text" maxlength="1000" value=""></textarea>
                </li>
            <ul>
                <li id="speakerLi">
                    <label class="shirtSize" for="audience">Audience Expertise Level* </label>
                    <br>
                    <select required class="element select medium" id="audience" name="audience"> 
                        <option value="" selected="selected"></option>
                        <option value="Beginner">Beginner</option>
                        <option value="Intermediate">Intermediate</option>
                        <option value="Advanced">Advanced</option>
                        <option value="Developer">Developer</option>
                    </select>  
                </li>
            </ul>
            <h2 class="post-title2"><strong>Additional Questions/Requests</strong></h2>
                <li id="speakerLi">
                    <textarea id="additional" name="additional" class="speakerForm" type="text" maxlength="1000" value=""></textarea>
                </li> 
                       
                        


                             <li class="buttons">
                                <input type="hidden" name="form_id" value="923064" />
                
                                <input id="saveForm" class="button_text" type="submit" name="submit" value="Submit" />
                            </li>
                        </form> 
                    </div>
                </div>
                
            </article>

            <!-- About the author -->
            
            <!-- /About the author -->

            <!-- Comments -->
            
            <!-- /Comments -->

            <!-- Leave a Comment -->
            
            <!-- /Leave a Comment -->

        </section>
        <!-- Content -->

        <hr class="page-divider transparent visible-xs"/>

        <!-- Sidebar -->
        <aside id="sidebar" class="sidebar col-sm-4 col-md-3">
        
            <div class="widget categories">
                <!--
                <h4 class="widget-title">Past Years</h4>
                <ul>
                    <li><a href="sf14.html">SharkFest'14</a></li>
                    <li><a href="sf13.html">SharkFest'13</a></li>
                    <li><a href="sf12.html">SharkFest'12</a></li>
                    <li><a href="sf11.html">Sharkfest'11</a></li>
                    <li><a href="sf10.html">Sharkfest'10</a></li>
                    <li><a href="sf09.html">Sharkfest'09</a></li>
                    <li><a href="sf08.html">Sharkfest'08</a></li>
                </ul> -->
            </div>
<!--

                <h4 style="margin-top:40px; margin-bottom:10px" class="widget-title">Sponsors</h4>
                <p><strong>Platinum Level</strong></p>
                <a href="http://www.cpacket.com/index.php" target="_blank"><img class="sponsors" style="width: 127px; margin-bottom:20px; margin-top: -5px" src="assets/img/sponsors/cpacket_logo.png"></a>
                <a href="http://www.metageek.net/" target="_blank"><img width="127" style="margin-bottom: 25px" src="assets/img/sponsors/metageek_logo.png">

                <p style="margin-bottom: 0px"><strong>Silver Level</strong></p>
                
                <a href="http://www.gigamon.com/" target="_blank"><img style="width:123px; margin-top: 20px; margin-bottom: 20px" class="sponsors" src="assets/img/sponsors/gigamon_logo.png"></a>
                <a href="http://appliance.cloudshark.org/" target="_blank"><img class="sponsors" width="129" src="assets/img/sponsors/cloudshark_logo.png"></a>
                <a href="http://www.dual-comm.com/" target="_blank"><img style="width:130px" class="sponsors" src="assets/img/sponsors/dualcomm_logo.png"></a>
               
                <a href="http://www.lovemytool.com/" target="_blank"><img style="width:125px;" class="sponsors" src="assets/img/sponsors/lovemtytool_Logo.png"></a>
                <a href="http://www.napatech.com/" target="_blank"><img style="width:130px" class="sponsors" src="assets/img/sponsors/napatech_logo.png"></a>
                 <a href="http://www.insidethestack.com/" target="_blank"><img style="width:120px; height:45px; margin-left:5px; margin-top: 10px" class="sponsors" src="assets/img/sponsors/inside_products_logo.png"></a>
                <a href="http://www.wiresharktraining.com/" target="_blank"><img style="width:130px;" class="sponsors" src="assets/img/sponsors/wireshark_university_logo.png"></a>
               
                <a href="http://www.bigswitch.com/" target="_blank"><img class="sponsors" style="margin-bottom:15px" width="130" src="assets/img/sponsors/big_switch_logo.png"></a>
               
                

                <p style="margin-bottom: 5px"><strong>Hosting Sponsor</strong></p>
                <a href="http://www.riverbed.com/" target="_blank"><img class="sponsors" style="margin-top: 5px;" src="assets/img/sponsors/riverbed.png"></a>
            </div>

-->
<!--
            <div class="widget tag-cloud">
                <h4 class="widget-title">Tags</h4>
                <ul>
                    <li><a href="#">Creative</a></li>
                    <li><a href="#">Design</a></li>
                    <li><a href="#">Art</a></li>
                    <li><a href="#">Autpor Name</a></li>
                    <li><a href="#">Coorperate</a></li>
                    <li><a href="#">Wordpress</a></li>
                    <li><a href="#">3D Animations</a></li>
                </ul>
            </div>

            <div class="widget">
                <h4 class="widget-title">Join The Newsletter</h4>
                <form method="post" action="#">
                    <div class="form-group">
                        <input type="text" placeholder="Type and hit enter... " class="form-control" name="search" title="search">
                        <input type="submit" hidden="hidden"/>
                    </div>
                </form>
            </div>

        </aside>
        <!-- Sidebar -->

        </div>
        </div>
        </section>
        <!-- /PAGE BLOG -->

    </div>
    <!-- /Content area -->

   <?php include "footer.php"; ?>