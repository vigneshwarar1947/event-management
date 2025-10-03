<!-- Masthead-->
<header class="masthead" style="background-color: #343a40;"> <!-- Darker background -->
    <div class="container h-100">
        <div class="row h-100 align-items-center justify-content-center text-center">
            <div class="col-lg-10 align-self-end mb-4" style="background: rgba(0, 0, 0, 0.5); padding: 20px; border-radius: 10px;">
                <h1 class="text-uppercase text-warning font-weight-bold">About Us</h1> <!-- Changed to yellow -->
                <hr class="divider my-4" style="border-top: 2px solid #ffc107;" /> <!-- Yellow divider -->
            </div>
        </div>
    </div>
</header>

<section class="page-section" style="background-color: #f8f9fa; color: #212529;"> <!-- Light background with dark text -->
    <div class="container">
        <?php echo html_entity_decode($_SESSION['system']['about_content']) ?>        
    </div>
</section>
