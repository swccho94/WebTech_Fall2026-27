<?php
// require "";
// require_once "";
include "../../Controller/RegistrationController.php";
?>
<!DOCTYPE html>
<html lang="en-US">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Registration</title>
        <link rel="stylesheet" href="../Design/Design.css">
    </head>
    <body>
        <h1>PHP Form Validation Example</h1>

        <!-- <p class="error">* required field</p> -->

        <form method="post" action="" novalidate>
            <label for="Name">Name:</label>
            <input type="text" id="Name" name="Name" value="<?php echo htmlspecialchars($Name); ?>">
            <span class="error">
                 <?php echo $NameError; ?>
            </span>

            <label for="Email">E-mail:</label>
            <input type="email" id="Email" name="Email" value="<?php echo htmlspecialchars($Email); ?>">
            <span class="error">
                 <?php echo $EmailError; ?>
            </span>

            <label for="Website">Website:</label>
            <input type="text" id="Website" name="Website" value="<?php echo htmlspecialchars($Website); ?>">
            <span class="error">
                 <?php echo $WebsiteError; ?>
            </span>

            <label for="Comment">Comment:</label>
            <textarea id="Comment" name="Comment"><?php echo htmlspecialchars($Comment); ?></textarea>
            <span class="error">
                 <?php echo $CommentError; ?>
            </span>

            <label>Gender:</label>

            <input type="radio" id="Female" name="Gender" value="Female" <?php echo $FemaleChecked; ?>>
            <label for="Female" class="gender">Female</label>

            <input type="radio" id="Male" name="Gender" value="Male" <?php echo $MaleChecked; ?>>
            <label for="Male" class="gender">Male</label>

            <input type="radio" id="Other" name="Gender" value="Other" <?php echo $OtherChecked; ?>>
            <label for="Other" class="gender">Other</label>

            <span class="error">
                 <?php echo $GenderError; ?>
            </span>

            <input type="submit" id="submit" value="Submit">

            <p class="success">
                <?php echo $SuccessMessage; ?>
            </p>
        </form>
    </body>
</html>