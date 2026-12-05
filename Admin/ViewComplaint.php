<?php
include("../Assets/Connection/Connection.php");
include("Head.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Complaint Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container my-5">

    <!-- User Complaints Section -->
    <h2 class="text-center mb-4">User Complaints</h2>
    <div class="table-responsive">
        <table class="table table-bordered table-striped">
            <thead class="table-dark text-center">
                <tr>
                    <th>Sl. No</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Content</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $i = 0;
                $selqry = "SELECT * FROM tbl_complaint c 
                           INNER JOIN tbl_user u ON c.user_id = u.user_id";
                $result = $con->query($selqry);
                while ($row = $result->fetch_assoc()) {
                    $i++;
                    ?>
                    <tr>
                        <td class="text-center"><?php echo $i; ?></td>
                        <td><?php echo $row["user_name"]; ?></td>
                        <td><?php echo $row["user_email"]; ?></td>
                        <td><?php echo $row["complaint_content"]; ?></td>
                        <td class="text-center">
                            <?php
                            if ($row["complaint_status"] == 0) {
                                echo "<a href='Reply.php?del={$row["complaint_id"]}' class='btn btn-primary btn-sm'>Reply</a>";
                            } else {
                                echo "<span class='badge bg-success'>{$row["complaint_reply"]}</span>";
                            }
                            ?>
                        </td>
                    </tr>
                    <?php
                }
                ?>
            </tbody>
        </table>
    </div>

    <!-- Volunteer Head Complaints Section -->
    <h2 class="text-center my-4">Volunteer Head Complaints</h2>
    <div class="table-responsive">
        <table class="table table-bordered table-striped">
            <thead class="table-dark text-center">
                <tr>
                    <th>Sl. No</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Content</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $i = 0;
                $selqry = "SELECT * FROM tbl_complaint c 
                           INNER JOIN tbl_volunteerhead u ON c.vh_id = u.vh_id";
                $result = $con->query($selqry);
                while ($row = $result->fetch_assoc()) {
                    $i++;
                    ?>
                    <tr>
                        <td class="text-center"><?php echo $i; ?></td>
                        <td><?php echo $row["vh_name"]; ?></td>
                        <td><?php echo $row["vh_email"]; ?></td>
                        <td><?php echo $row["complaint_content"]; ?></td>
                        <td class="text-center">
                            <?php
                            if ($row["complaint_status"] == 0) {
                                echo "<a href='Reply.php?del={$row["complaint_id"]}' class='btn btn-primary btn-sm'>Reply</a>";
                            } else {
                                echo "<span class='badge bg-success'>{$row["complaint_reply"]}</span>";
                            }
                            ?>
                        </td>
                    </tr>
                    <?php
                }
                ?>
            </tbody>
        </table>
    </div>

    <!-- Volunteer Complaints Section -->
    <h2 class="text-center my-4">Volunteer Complaints</h2>
    <div class="table-responsive">
        <table class="table table-bordered table-striped">
            <thead class="table-dark text-center">
                <tr>
                    <th>Sl. No</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Content</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $i = 0;
                $selqry = "SELECT * FROM tbl_complaint c 
                           INNER JOIN tbl_volunteer u ON c.volunteer_id = u.volunteer_id";
                $result = $con->query($selqry);
                while ($row = $result->fetch_assoc()) {
                    $i++;
                    ?>
                    <tr>
                        <td class="text-center"><?php echo $i; ?></td>
                        <td><?php echo $row["volunteer_name"]; ?></td>
                        <td><?php echo $row["volunteer_email"]; ?></td>
                        <td><?php echo $row["complaint_content"]; ?></td>
                        <td class="text-center">
                            <?php
                            if ($row["complaint_status"] == 0) {
                                echo "<a href='Reply.php?del={$row["complaint_id"]}' class='btn btn-primary btn-sm'>Reply</a>";
                            } else {
                                echo "<span class='badge bg-success'>{$row["complaint_reply"]}</span>";
                            }
                            ?>
                        </td>
                    </tr>
                    <?php
                }
                ?>
            </tbody>
        </table>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
<?php
include("Foot.php");
?>
</html>
