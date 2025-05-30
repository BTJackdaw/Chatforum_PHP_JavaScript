<div class="usernameChange">
        <form action="">
            <label></label>
            <input type="text" name="username" placeholder="newUsername123" >
            <button id="changeUname-btn" type="submit" name="changeUname-btn">Change Username</button>
            
        </form>
    </div>

    <div class="emailChange">
        <form action="">
            <label></label>
            <input type="text" name="email" placeholder="new.example@email.com">
            <button id="changeEmail-btn" type="submit" name="changeEmailBtn">Change E-mail</button>           
        </form>
    </div>

    <div class="passwordChange">
        <form action="">
            <label for="password" ></label>
            <input type="password" name="password" placeholder="*******">
            <button id="changePsw-btn" type="submit" name="changePswBtn">Change password</button>
        </form>
    </div>

    <div class="deleteUser">
    <h2>Do you want to delete your account?</h2>

    <form method="Post" onsubmit="return confirm('Do you want to delete your account? This cannot be undone!');">
        <input type ="submit" name delete_user value="Delete user">
    </form>
</div>