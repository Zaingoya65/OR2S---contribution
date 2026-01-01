<link rel='stylesheet' type='text/css' href='/or2s/User/booking/css/tickets.css' />
<section>
    <div class="form-container">
        <div class="title"><h3>My Tickets</h3></div>
        
        <div class="row" style="overflow-x: scroll;">
            <table id="table-id" class="table">
                <thead>
                    <tr>
                        <th>Booking ID</th>
                        <th>PNR Number</th>
                        <th>Name</th>
                        <th>Age</th>
                        <th>Gender</th>
                        <th>Berth</th>
                        <th>Train Name</th>
                        <th>Source</th>
                        <th>Destination</th>
                        <th>Class</th>
                        <th>Quota</th>
                        <th>Seat No</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($tickets) > 0): ?>
                        <?php foreach ($tickets as $row): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($row['book_id']); ?></td>
                                <td><?php echo htmlspecialchars($row['p_id']); ?></td>
                                <td><?php echo htmlspecialchars($row['f_name'] . ' ' . $row['l_name']); ?></td>
                                <td><?php echo htmlspecialchars($row['age']); ?></td>
                                <td><?php echo ($row['gender'] == 1) ? 'Male' : 'Female'; ?></td>
                                <td>
                                    <?php
                                        // Simplified Berth mapping
                                        echo ($row['berth'] == 1) ? 'Lower' : 'Upper'; // etc
                                    ?>
                                </td>
                                <td><?php echo htmlspecialchars($row['train_name']); ?></td>
                                <td><?php echo htmlspecialchars($row['source']); // Should map ID to Name if possible, currently ID in DB? ?></td>
                                <td><?php echo htmlspecialchars($row['dest']); ?></td>
                                <td><?php echo htmlspecialchars($row['class']); ?></td>
                                <td><?php echo htmlspecialchars($row['quota']); ?></td>
                                
                                <td><?php echo rand(1, 100); // Seat No Simulation ?></td>
                                <td style="background: green;color: #fff;"><b>Confirmed (CNF)</b></td>
                                <td>
                                    <!-- Print link to legacy or new print page? For now keep legacy link if it works, or just # -->
                                    <a target="_blank" href="#">Print</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="14"><center>NO RECORD FOUND !!</center></td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</section>
