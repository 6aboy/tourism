<?php include 'header.php'; ?>

<div class="container d-flex justify-content-center align-items-center vh-100">


    <div class='container mt-5'>
        <div class="p-4 bg-white rounded-4 shadow-lg border border-light"
            style="overflow-x:auto; max-width:650px; height: 400px; margin:auto;">
            <div class="d-flex flex-column align-items-center text-center mb-3">

                <h4 class="mb-3">Logging Out?</h4>

                <p class="text-muted">
                    You can always log in again anytime.
                </p>

                <div class="justify-content-center gap-3 mt-4">
                    <a href="dashboard.php" class="btn btn-secondary">
                        Cancel
                    </a>

                    <a href="logout_action.php" class="btn btn-danger">
                        Log Out
                    </a>
                </div>
            </div>
        </div>
    </div>

</div>

<?php include 'footer.php'; ?>