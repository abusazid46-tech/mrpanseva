<?php 
// Database  Details 
$hostname = "localhost";
$username = "u773980124_print";
$password = "#vpyOrRd9";
$database = "u773980124_print";

// Establish connection
$ak47_conn = mysqli_connect($hostname, $username, $password, $database);

// Check connection
if (!$ak47_conn) {
    // Include links.php for necessary dependencies (e.g., jQuery and Swal)
    include('links.php');
    ?>
    <script>
    $(document).ready(function() {
        Swal.fire(
            'Oops',
            'Database Connection Failed',
            'error'
        );
    });
    </script>
    <?php
}
?>
