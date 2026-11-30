<?php

function validateName($Name)
{
    if($Name == "")
        {
            return "Name Required";
        }   
    if(!preg_match("/^[a-zA-Z][a-zA-Z .]{2,49}$/", $Name))
        {
            return "Name must start with a letter and contain only letters, spaces or dots (3-50 characters)";
        }
    return "";
}

function validateEmail($Email)
{
    if($Email == "")
        {
            return "Email Is Required";
        }
    if(!filter_var($Email, FILTER_VALIDATE_EMAIL))
        {
            return "Enter a Valid Email Address";
        }
    return "";
}

function validateWebsite($Website)
{
    if($Website == "")
        {
            return "Website Is Required";
        }
    if(!filter_var($Website, FILTER_VALIDATE_URL))
        {
            return "Enter a Valid Website URL";
        }
    if(!preg_match("/^https?:\/\//i", $Website))
        {
            return "Website must start with http:// or https://";
        }
    return "";
}

function validateComment($Comment)
{
    if($Comment == "")
        {
            return "Comment Is Required";
        }
    if(strlen($Comment) < 5)
        {
            return "Comment Must be at least 5 characters";
        }
    if(strlen($Comment) > 250)
        {
            return "Comment Must not exceed 250 characters";
        }
    return "";
}

function validateGender($Gender)
{
    if($Gender == "")
        {
            return "Gender Is Required";
        }
    if(!preg_match("/^(Female|Male|Other)$/", $Gender))
        {
            return "Select a Valid Gender";
        }
    return "";
}



$Name = $Email = $Website = $Comment = $Gender = "";
$NameError = $EmailError = $WebsiteError = $CommentError = $GenderError = "";

$FemaleChecked = $MaleChecked = $OtherChecked = "";
$SuccessMessage = "";


if(($_SERVER["REQUEST_METHOD"] ?? "") == "POST")
    {
        $Name = trim($_POST["Name"] ?? "");
        $Email = trim($_POST["Email"] ?? "");
        $Website = trim($_POST["Website"] ?? "");
        $Comment = trim($_POST["Comment"] ?? "");
        $Gender = $_POST["Gender"] ?? "";

        $NameError = validateName($Name);
        $EmailError = validateEmail($Email);
        $WebsiteError = validateWebsite($Website);
        $CommentError = validateComment($Comment);
        $GenderError = validateGender($Gender);

        if($Gender == "Female")
            {
                $FemaleChecked = "checked";
            }
        if($Gender == "Male")
            {
                $MaleChecked = "checked";
            }
        if($Gender == "Other")
            {
                $OtherChecked = "checked";
            }

        if($NameError == "" && $EmailError == "" && $WebsiteError == "" && $CommentError == "" && $GenderError == "")
            {
                $SuccessMessage = "Registration Successful!";
            }
    }
?>