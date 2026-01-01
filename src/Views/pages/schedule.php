<link rel="stylesheet" href="/or2s/User/css/pages.css">
<center>
    <div class="schedule">
        <form action="" method="POST">
            <h1 id="sche" style="margin-top: 0;">Train Schedule</h1>
            <input class="schd" type="text" id="train-box" name="train_num" placeholder="Enter Train Number" autocomplete="off" required>
            <input class="submitbtn" type="submit" id="search" value="Search" name="search">
        </form>

        <?php if (isset($trainSchedule) && count($trainSchedule) > 0): ?>
            <div style="margin-top: 10px;">
                <table>
                    <thead>
                        <tr>
                            <th>Train Number</th>
                            <th>Train Name</th>
                            <th>Source</th>
                            <th>Destination</th>
                            <th>Runs On</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($trainSchedule as $row): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($row['train_num']); ?></td>
                                <td><b><?php echo htmlspecialchars($row['train_name']); ?></b></td>
                                <td>
                                    <?php 
                                        echo ($row['schedule_from'] == 1) ? 'ADRA' : (($row['schedule_from'] == 19) ? 'KGP' : $row['schedule_from']); 
                                    ?>
                                </td>
                                <td>
                                    <?php 
                                        echo ($row['schedule_to'] == 1) ? 'ADRA' : (($row['schedule_to'] == 19) ? 'KGP' : $row['schedule_to']); 
                                    ?>
                                </td>
                                <td><?php echo htmlspecialchars($row['days']); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php elseif (isset($_POST['search'])): ?>
            <div style="margin-top: 10px;">
                <center>NO RECORD FOUND !!</center>
            </div>
        <?php endif; ?>

        <?php if (isset($stops) && count($stops) > 0): ?>
            <div style="margin-top: 10px;">
                <h3>Stops</h3>
                <table>
                    <thead>
                        <tr>
                            <th>Sl. No.</th>
                            <th>Station Code</th>
                            <th>Station Name</th>
                            <th>Division</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($stops as $row): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($row['ord']); ?></td>
                                <td><?php echo htmlspecialchars($row['stop_code']); ?></td>
                                <td><?php echo htmlspecialchars($row['stop_name']); ?></td>
                                <td><?php echo htmlspecialchars($row['division_id']); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</center>
