<?php include 'header.php'; ?>

<h2 class="mb-4">Message Management</h2>

<div class="card shadow-sm">
    <div class="card-body p-0">

        <div class="row g-0" style="height: 70vh;">

            <!-- LEFT SIDE - Conversation List -->
            <div class="col-md-4 border-end">

                <!-- Search -->
                <div class="p-3 border-bottom">
                    <div class="input-group">
                        <input type="text" class="form-control" placeholder="Search...">
                        <span class="input-group-text">
                            🔍
                        </span>
                    </div>
                </div>

                <!-- Chat List -->
                <div class="list-group list-group-flush overflow-auto" style="height: 60vh;">

                    <a href="#" class="list-group-item list-group-item-action active">
                        <div class="d-flex align-items-center">
                            <div class="me-3 fs-4">👤</div>
                            <div>
                                <strong>Ann Cruz</strong><br>
                                <small>Hello po admin</small>
                            </div>
                        </div>
                    </a>

                    <a href="#" class="list-group-item list-group-item-action">
                        <div class="d-flex align-items-center">
                            <div class="me-3 fs-4">👤</div>
                            <div>
                                <strong>Mae Ann</strong><br>
                                <small>Hi po admin</small>
                            </div>
                        </div>
                    </a>

                    <!-- More placeholder users -->
                    <a href="#" class="list-group-item list-group-item-action">
                        <div class="d-flex align-items-center">
                            <div class="me-3 fs-4">👤</div>
                            <div>
                                <strong>Juan Dela Cruz</strong><br>
                                <small>Good morning</small>
                            </div>
                        </div>
                    </a>

                </div>
            </div>

            <!-- RIGHT SIDE - Chat Window -->
            <div class="col-md-8 d-flex flex-column">

                <!-- Chat Header -->
                <div class="p-3 border-bottom d-flex align-items-center">
                    <div class="me-3 fs-4">👤</div>
                    <div>
                        <strong>Ann Cruz</strong><br>
                        <small>09222222222</small>
                    </div>
                </div>

                <!-- Chat Messages -->
                <div class="flex-grow-1 p-3 overflow-auto" style="background: #f8f9fa;">

                    <!-- User Message -->
                    <div class="mb-3">
                        <div class="bg-white p-2 rounded shadow-sm d-inline-block">
                            Hello po admin
                        </div>
                    </div>

                    <!-- Admin Reply -->
                    <div class="mb-3 text-end">
                        <div class="bg-primary text-white p-2 rounded shadow-sm d-inline-block">
                            Hello! How can I help you?
                        </div>
                    </div>

                </div>

                <!-- Message Input -->
                <div class="p-3 border-top">
                    <div class="input-group">
                        <input type="text" class="form-control" placeholder="Type your message...">
                        <button class="btn btn-primary">
                            Send
                        </button>
                    </div>
                </div>

            </div>

        </div>

    </div>
</div>

<?php include 'footer.php'; ?>
