<!-- CHANGE USERNAME -->

<!-- CHANGE PASSWORD -->

<!-- CHANGE EMAIL -->






<!-- DELETE USER -->
<div class="deleteUser">
    <h2>Do you want to delete your account?</h2>

    <form method="Post" onsubmit="return confirm('Do you want to delete your account? This cannot be undone!');">
        <input type ="submit" name delete_user value="Delete user">
    </form>
</div>

<?php
if(isset($_POST['delete_user'])){
    $stmt = $db->prepare('DELETE FROM user WHERE userID = :id');
    $stmt->bind_param(':id', $userID, SQLITE3_INTEGER);
    $stmt->execute();

    session_destroy();
    header('');
    exit;
}
?>