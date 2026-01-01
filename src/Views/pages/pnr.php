<link rel="stylesheet" type="text/css" href="/or2s/User/pages/css/pages.css">
<div class="schedule">
    <form action="" method="POST">
        <h1 style="margin-top: 0;">PNR</h1>
        <label for="pnr">Enter your PNR</label><br>
        <input class="schd" type="text" id="pnr" name="getdata" autocomplete="off" required>
        <input class="submitbtn" type="submit" id="search" value="Search" name="search">
    </form>

    <?php if ($searchPerformed): ?>
        <div style="margin-top: 10px;">
            <table>
                <thead>
                    <tr>
                        <th>PNR Number</th>
                        <th>Booking ID</th>
                        <th>Name</th>
                        <th>Date Of Birth</th>
                        <th>Gender</th>
                        <th>Berth Preference</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($pnrResults) > 0): ?>
                        <?php foreach ($pnrResults as $row): ?>
                            <tr class="deleteData">
                                <td><?php echo htmlspecialchars($row['p_id']); ?></td>
                                <td><?php echo htmlspecialchars($row['book_id']); ?></td>
                                <td><?php echo htmlspecialchars($row['f_name'] . ' ' . $row['l_name']); ?></td>
                                <td><?php echo date('d-m-Y', strtotime($row['age'])); ?></td>
                                <td><?php echo ($row['gender'] == 1) ? 'Male' : 'Female'; ?></td>
                                <td>
                                    <?php
                                    $b = $row['berth'];
                                    if ($b == 1) echo 'Lower Berth';
                                    elseif ($b == 2) echo 'Middle Berth';
                                    else echo 'Upper Berth'; // Simplified legacy logic
                                    ?>
                                </td>
                                <td>
                                    <button name="cancel" class="removeBtn">Cancel</button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7"><center>NO RECORD FOUND !!</center></td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.3/jquery.min.js"></script>
<script>
    $(document).on("click", ".removeBtn", function() {
        // Logic for removing from DOM (and server? Legacy didn't have server-side delete logic on button click, just styling)
        // If cancellation is needed, it should be a form submission or AJAX.
        // Legacy: <button name="cancel" class="removeBtn">Cancel</button> inside the loop but outside a form?
        // Legacy pnr.php line 131: <button name="cancel" class="removeBtn">Cancel</button>
        // JS: $(this).closest('.deleteData').remove();
        // It just removes from view. I will keep it as is.
        $(this).closest('.deleteData').remove();
    });
</script>
