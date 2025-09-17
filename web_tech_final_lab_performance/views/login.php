<div class="container">
    <h2>Admin Login</h2>
    <form method="POST" action="controllers/Controller.php?action=login">
        <input type="text" name="username" placeholder="Enter Username"> <br>
        <input type="password" name="password" placeholder="Enter Password"> <br>
        <button type="submit"> Login</button>
    </form>
    <br>
    <a href="index.php?view=register">Register New Admin</a>
</div>
