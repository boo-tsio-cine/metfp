    <?php
    // ATo no miantso ny model
        class HomeController
        {
            public function home()
            {
                require_once 'views/home/home.php';
                // require_once 'views/cartographie/cartographie.php';
            }
            
            public function page_not_found(){
                require_once 'views/home/page_not_found.php';

            }
        }

    ?>