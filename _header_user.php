<nav class="usernavbar">
                <div class="webname">
                    <img src="img/logo.jpeg" width="50px" alt="">
                    <h1>Green Digital</h1>
                </div>
                <ul>
                    <?php if (isset($_SESSION['user']['username'])) : ?>
                        <div class="username me-3  navbar_item"  onclick="openPopup('#navbar_popup')"  >
                            <a class="text-center navbar_item" ><?= $_SESSION['user']['fullname'] ?></a>
                            <div class="navbar_popup" id="navbar_popup">
                                 <a href="edit_user.php">แก้ไขผู้ใช้</a>
                            </div>
                         </div>
                            
                        <a href="db/logout.php" onclick="return window.confirm('คุณแน่ใจหรอที่จะออกจากระบบ')" class="text-light btn btn-danger">ออกจากระบบ</a>
                    <?php else: ?>
                        <a class="btn-login" href="login.php">เข้าสู่ระบบ</a>
                        <a class="btn-register" href="register.php">สมัครสมาชิก</a>
                    <?php endif ?>
                    
                </ul>
            </nav>