<?php include 'db.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Business Listing</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <!-- Raty -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/raty/3.1.1/jquery.raty.min.js"></script>
</head>
<body>

<div class="container mt-5">
    <h2>Business Listing</h2>

    <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#businessModal">
        Add Business
    </button>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Business Name</th>
                <th>Address</th>
                <th>Phone</th>
                <th>Email</th>
                <th>Average Rating</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody id="businessTable"></tbody>
    </table>

    <!-- Add Business Modal -->
    <div class="modal fade" id="businessModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
        <form id="businessForm">
            <div class="modal-header">
            <h5 class="modal-title" id="modalTitle">Add Business</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <input type="hidden" name="id" id="business_id">

            <div class="modal-body">
            <div class="mb-3">
                <label>Name</label>
                <input type="text" name="name" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Address</label>
                <textarea name="address" class="form-control"></textarea>
            </div>

            <div class="mb-3">
                <label>Phone</label>
                <input type="text" name="phone" class="form-control">
            </div>

            <div class="mb-3">
                <label>Email</label>
                <input type="email" name="email" class="form-control">
            </div>
            </div>

            <div class="modal-footer">
            <button type="submit" class="btn btn-success">Save</button>
            </div>
        </form>
        </div>
    </div>
    </div>

    <!-- Rating Modal -->
    <div class="modal fade" id="ratingModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
        <form id="ratingForm">

            <div class="modal-header">
            <h5 class="modal-title">Submit Rating</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">

            <input type="hidden" name="business_id" id="rating_business_id">

            <div class="mb-3">
                <label>Name</label>
                <input type="text" name="name" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Email</label>
                <input type="email" name="email" class="form-control">
            </div>

            <div class="mb-3">
                <label>Phone</label>
                <input type="text" name="phone" class="form-control">
            </div>

            <div class="mb-3">
                <label>Rating</label>
                <div id="userRating"></div>
            </div>

            </div>

            <div class="modal-footer">
            <button type="submit" class="btn btn-success">Submit Rating</button>
            </div>

        </form>
        </div>
    </div>
    </div>
</div>

<script src="assets/js/script.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>