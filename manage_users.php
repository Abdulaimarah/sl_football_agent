<?php

 
 
 
 

include 'db_config.php'; 


$sql = "SELECT 
            u.first_name, u.last_name, u.email, r.role_name, u.club, u.position
        FROM 
            users u
        JOIN 
            roles r ON u.role_id = r.role_id
        ORDER BY 
            r.role_name, u.last_name";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>User Management Dashboard</title>
    <link rel="stylesheet" href="style.css"> 
    <style>
        
        body {padding: 20px;}
        h1 {color: #3b02ca;} 
        table {width: 100%; border-collapse: collapse; margin-top: 20px; font-family: sans-serif;}
        th, td {border: 1px solid #ddd; padding: 10px; text-align: left;}
        th {background-color: #3b02ca; color: white;}
        tr:nth-child(even) {background-color: #f9f9f9;}
    </style>
</head>
<body>
    <h1>System Users & Roles Overview</h1>
    
    <?php 
    
    if ($result && $result->num_rows > 0): 
    ?>
    <table>
        <thead>
            <tr>
                <th>Role</th>
                <th>Name</th>
                <th>Email</th>
                <th>Club (Player/Manager)</th>
                <th>Position (Player)</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            
            while($row = $result->fetch_assoc()): 
            ?>
            <tr>
                <td><?php echo htmlspecialchars($row['role_name']); ?></td>
                <td><?php echo htmlspecialchars($row['first_name'] . ' ' . $row['last_name']); ?></td>
                <td><?php echo htmlspecialchars($row['email']); ?></td>
                <td><?php echo htmlspecialchars($row['club'] ?? 'N/A'); ?></td>
                <td><?php echo htmlspecialchars($row['position'] ?? 'N/A'); ?></td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
    <?php else: ?>
    <p>No users found in the database. Please ensure your SQL code has been run successfully in phpMyAdmin.</p>
    <?php endif; ?>

    <?php 
    
    $conn->close(); 
    ?>
</body>
</html>