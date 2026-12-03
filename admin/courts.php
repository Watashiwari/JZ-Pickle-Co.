<?php

session_start();

include "../php/connection.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit();
}

if ($_SESSION['role'] != "Admin") {
    header("Location: ../index.php");
    exit();
}

$search = "";
if (isset($_GET['search'])) {
    $search = trim($_GET['search']);
}

$sql = "SELECT *
        FROM courts
        WHERE court_name LIKE ?
           OR location LIKE ?
           OR status LIKE ?
        ORDER BY court_id ASC";

$params = array(
    "%".$search."%",
    "%".$search."%",
    "%".$search."%"
);

$stmt = sqlsrv_query($conn, $sql, $params);
if ($stmt == false)
    die(print_r(sqlsrv_errors(), true));

?>

<!DOCTYPE html>
<html>
    <head>
        <title>Court Management | JZ Pickle Co.</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
        <link rel="stylesheet" href="../css/style.css">
    </head>

    <body>
        <?php include "includes/navbar.php"; ?>

        <section class="profile-section">
            <section class="profile-banner">
                <div class="container">
                    <h1>COURT MANAGEMENT</h1>
                    <p>
                        Manage pickleball courts, rates, and availability.
                    </p>
                </div>
            </section>

            <div class="container">
                <div class="d-flex flex-row flex-wrap align-items-center gap-2 mb-4">
                    <div class="search-box search-box-left m-0" style="width: auto;">
                        <form method="GET" action="courts.php">
                            <input
                                type="text"
                                name="search"
                                class="search-input"
                                placeholder="Search court..."
                                value="<?php echo htmlspecialchars($search, ENT_QUOTES, 'UTF-8'); ?>">

                            <button type="submit" class="btn">
                                Search
                            </button>

                            <a href="courts.php" class="btn-reset">
                                Reset
                            </a>

                            <button type="button" class="btn-submit" onclick="openAddCourtModal()">
                                + Add Court
                            </button>
                        </form>
                    </div>
                </div>

                <div class="table-container">
                    <table class="admin-table">
                        <tr>
                            <th>ID</th>
                            <th>Image</th>
                            <th>Court Name</th>
                            <th>Location</th>
                            <th>Hourly Rate</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>

                        <?php
                            if (sqlsrv_has_rows($stmt)) {
                                while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
                                    $court_id = (int)$row['court_id'];
                                    $court_name = htmlspecialchars($row['court_name'], ENT_QUOTES, "UTF-8");
                                    $location = htmlspecialchars($row['location'], ENT_QUOTES, "UTF-8");
                                    $rate_raw = htmlspecialchars((string)$row['hourly_rate'], ENT_QUOTES, "UTF-8");
                                    $hourly_rate = number_format((float)$row['hourly_rate'], 2);
                                    $status = htmlspecialchars($row['status'], ENT_QUOTES, "UTF-8");
                                    $image = htmlspecialchars($row['image'], ENT_QUOTES, "UTF-8");

                                    if ($row['status'] == "Available") {
                                        $status_badge = "<span class='status-available'>Available</span>";
                                    } else {
                                        $status_badge = "<span class='status-unavailable'>".$status."</span>";
                                    }

                                    echo "<tr>
                                            <td>".$court_id."</td>
                                            <td><img src='../images/".$image."' alt='".$court_name."' style='width:70px; height:50px; object-fit:cover; border-radius:6px;'></td>
                                            <td>".$court_name."</td>
                                            <td>".$location."</td>
                                            <td>₱".$hourly_rate."</td>
                                            <td>".$status_badge."</td>
                                            <td>
                                                <button type='button' class='btn-confirm'
                                                    data-id='".$court_id."'
                                                    data-name='".$court_name."'
                                                    data-location='".$location."'
                                                    data-rate='".$rate_raw."'
                                                    data-status='".$status."'
                                                    data-image='".$image."'
                                                    onclick='openEditCourtModal(this)'>Edit</button>
                                                <button type='button' class='btn-cancel'
                                                    onclick='openDeleteCourtModal(".$court_id.")'>Delete</button>
                                            </td>
                                        </tr>";
                                }
                            } else {
                                echo "<tr>
                                        <td colspan='7' style='text-align:center;'>
                                            No courts found.
                                        </td>
                                    </tr>";
                            }
                        ?>
                    </table>
                </div>
            </div>
        </section>

        <!-- ADD COURT MODAL -->
        <div id="addCourtModal" class="login-modal">
            <div class="login-box register-box">
                <span class="close-btn" onclick="closeAddCourtModal()">&times;</span>

                <h2>Add Court</h2>
                <p class="modal-subtitle">
                    Register a new pickleball court to JZ Pickle Co.
                </p>

                <p class="required-note">
                    <span class="required">*</span> Indicates required fields.
                </p>

                <form action="process_add_court.php" method="POST" enctype="multipart/form-data">
                    <div class="form-row">
                        <div class="form-group">
                            <label>Court Name <span class="required">*</span></label>
                            <input type="text" name="court_name" placeholder="e.g., The Dink Lab" required>
                        </div>

                        <div class="form-group">
                            <label>Hourly Rate (₱) <span class="required">*</span></label>
                            <input type="number" step="0.01" name="hourly_rate" placeholder="e.g., 350.00" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Location <span class="required">*</span></label>
                        <input type="text" name="location" placeholder="e.g., Imus, Cavite" required>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label>Status <span class="required">*</span></label>
                            <select name="status" required>
                                <option value="Available">Available</option>
                                <option value="Unavailable">Unavailable</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Court Image <span class="required">*</span></label>
                            <input type="file" name="image" accept="image/*" required>
                        </div>
                    </div>

                    <button type="submit" class="login-btn">
                        ADD COURT
                    </button>
                </form>
            </div>
        </div>

        <!-- EDIT COURT MODAL -->
        <div id="editCourtModal" class="login-modal">
            <div class="login-box register-box">
                <span class="close-btn" onclick="closeEditCourtModal()">&times;</span>

                <h2>Edit Court</h2>
                <p class="modal-subtitle">
                    Update pickleball court details, rate, or availability.
                </p>

                <p class="required-note">
                    <span class="required">*</span> Indicates required fields.
                </p>

                <form action="process_edit_court.php" method="POST" enctype="multipart/form-data">
                    <input type="hidden" id="editCourtId" name="court_id">
                    <input type="hidden" id="editCourtCurrentImage" name="current_image">

                    <div class="form-row">
                        <div class="form-group">
                            <label>Court Name <span class="required">*</span></label>
                            <input type="text" id="editCourtName" name="court_name" required>
                        </div>

                        <div class="form-group">
                            <label>Hourly Rate (₱) <span class="required">*</span></label>
                            <input type="number" step="0.01" id="editCourtRate" name="hourly_rate" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Location <span class="required">*</span></label>
                        <input type="text" id="editCourtLocation" name="location" required>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label>Status <span class="required">*</span></label>
                            <select id="editCourtStatus" name="status" required>
                                <option value="Available">Available</option>
                                <option value="Unavailable">Unavailable</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Replace Image (Optional)</label>
                            <input type="file" name="image" accept="image/*">
                        </div>
                    </div>

                    <button type="submit" class="login-btn">
                        SAVE CHANGES
                    </button>
                </form>
            </div>
        </div>

        <!-- DELETE COURT MODAL -->
        <div id="deleteCourtModal" class="login-modal">
            <div class="login-box" style="max-width:430px; text-align:center;">
                <span class="close-btn" onclick="closeDeleteCourtModal()">&times;</span>

                <h2>Delete Court</h2>
                <p class="modal-subtitle">
                    Are you sure you want to delete this court?
                    <br>
                    This action cannot be undone.
                </p>

                <form action="delete_court.php" method="POST">
                    <input type="hidden" id="deleteCourtId" name="court_id">

                    <div style="margin-top:30px; display:flex; justify-content:center; gap:15px;">
                        <button type="submit" class="btn-delete">
                            Delete
                        </button>

                        <button type="button" class="btn btn-secondary" onclick="closeDeleteCourtModal()">
                            Cancel
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- FOOTER -->
        <?php include "footer.php"; ?>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
        <script src="../js/login_modal.js"></script>
    </body>
</html>