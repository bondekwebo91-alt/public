<?php
function create_id_card($name, $age, $email, $gender)
{
?>
    <div class="id-card" style="background-color: <?php echo $gender === "male" ? "blue" : "red"; ?>">
        <h1><?php echo $name; ?></h1>
        <p><?php echo $age; ?></p>
        <p><?php echo $email; ?></p>
        <p><?php echo $gender; ?></p>
    </div>
<?php
}
