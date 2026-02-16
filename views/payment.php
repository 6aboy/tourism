<?php include 'header.php'; ?>

<h2 class="mb-4">Payment Management</h2>

<div class="card shadow-sm">
    <div class="card-body p-0">

        <div class="table-responsive">
            <table class="table table-hover mb-0 align-middle">

                <thead class="table-dark">
                    <tr>
                        <th>Guest Info</th>
                        <th>Party Size</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th class="text-center">Action</th>
                    </tr>
                </thead>

                <tbody>

                    <!-- Sample Row -->
                    <tr>

                        <!-- Guest Info -->
                        <td>
                            <strong>Name:</strong> Ann Cruz <br>
                            <strong>Contact No:</strong> 09222222222
                        </td>

                        <!-- Party Size -->
                        <td>2</td>

                        <!-- Total -->
                        <td>1,350.00</td>

                        <!-- Status -->
                        <td>
                            <span class="badge bg-warning text-dark">
                                Unpaid
                            </span>
                        </td>

                        <!-- Action -->
                        <td class="text-center">
                            <button class="btn btn-sm btn-success">
                                Update
                            </button>
                        </td>

                    </tr>

                    <!-- Empty State Example -->
                    <!--
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">
                            No payment records found.
                        </td>
                    </tr>
                    -->

                </tbody>

            </table>
        </div>

    </div>
</div>

<?php include 'footer.php'; ?>
