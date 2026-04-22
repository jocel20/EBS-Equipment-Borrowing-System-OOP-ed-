<?php 
// Display session error message if it exists
if (isset($_SESSION['status']) && isset($_SESSION['status_code'])) {
?>
<script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
<script>
    setTimeout(function() {
        swal({
            title: "<?php echo $_SESSION['status']; ?>",
            icon: "<?php echo $_SESSION['status_code']; ?>",
            timer: 2500,
            button: "Close",
        }).then(
            function () {},
            function (dismiss) {}
        );
    }, 1500);
</script>
<?php 
    // Unset the session error message after displaying
    unset($_SESSION['status']);
    unset($_SESSION['status_code']);
}
?>
