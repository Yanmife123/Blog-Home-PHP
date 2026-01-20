<div class="container-fluid">

    <!-- Page Heading -->
    <div class="row">
        <div class="col-lg-12">
            <h1 class="page-header">
                Admin
                <small>Subheading</small>
            </h1>
            <?php
            /* this is used to checked the create user method */
            // $user = new Users();
            // $user->username = "testing";
            // $user->password = "testing";
            // $user->first_name = "testing";
            // $user->last_name = "testing";
            // $user->create();

            /* this is used to check the find user by their specify id */
            // $found_user = Users::find_users_by_id(2);
            // echo $found_user->username;

            /* this is checking the find all user method */
            // $users = Users::find_all();
            // foreach ($users as $user) {
            //     echo $user->username . '<br />';
            // }

            /* this is testing the update method */
            // $users = Users::find_users_by_id(8);
            // $users->password = "ADESANYA123";
            // $users->username = "ADESANYA";
            // $users->first_name = "Yomyom";
            // $users->last_name = "Igwe";
            // $users->update();

            /* this is checking the delete method  */
            // $users = Users::find_users_by_id(2);
            // $users->delete();


            /* testing the save method  */
            // $users = Users::find_users_by_id(5);
            // $users->password = "checking1@";
            // $users->save();

            // $user = new Users();
            // $user->username = "NEW USER";
            // $user->save();

            // $photos = Photo::find_all();
            // foreach ($photos as $photo) {
            //     echo $photo->title . '<br />';
            // }

            // $photo = new Photo();
            // $photo->title = "just some test title";
            // $photo->size = 20;
            // $photo->create();
            echo SITE_ROOT;
            ?>

            <ol class="breadcrumb">
                <li>
                    <i class="fa fa-dashboard"></i> <a href="index.html">Dashboard</a>
                </li>
                <li class="active">
                    <i class="fa fa-file"></i> Blank Page
                </li>
            </ol>
        </div>
    </div>
    <!-- /.row -->

</div>
<!-- /.container-fluid -->