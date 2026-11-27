<?php

// Tables key names
const MOVIE_ID_KEYNAME = 'movie_id';
const MOVIE_TITLE_KEYNAME = 'movie_title';
const MOVIE_CATEGORY_KEYNAME = 'category_name';
const MOVIE_PICTURE_KEYNAME = 'movie_picture';
const MOVIE_SUMMARY_KEYNAME = 'movie_summary';
const MOVIE_RANK_KEYNAME = 'movie_rank';
const MOVIE_TIME_KEYNAME = 'movie_time';
const MOVIE_TRAILER_KEYNAME = 'movie_trailer';
const MOVIE_YEAR_KEYNAME = 'movie_year';
const MOVIE_IS_WATCHED_KEYNAME = 'movie_is_watched';

const CATEGORY_ID_KEYNAME = 'category_id';
const CATEGORY_NAME_KEYNAME = 'category_name';
const CATEGORY_IS_ARCHIVED_KEYNAME = 'category_is_archived';

const USER_ID_KEYNAME = 'user_id';
const USER_PSEUDO_KEYNAME = 'user_pseudo';
const USER_PASSWORD_KEYNAME = 'user_password';
const USER_IS_ADMIN = 'user_is_admin';

// Session
const SESSION_USER = 'user';
const LOCATION_SIGNIN = 'Location: signin.php';
const LOCATION_LIST = 'Location: list.php';
const LOCATION_INDEX = 'Location: index.php';
const LOCATION_CATEGORY = 'Location: category.php';
const LOCATION_ADD = 'Location: add.php';

// GET POST User
const GP_USER_ID = 'id';
const GP_USER_PSEUDO = 'pseudo';
const GP_USER_IS_ADMIN = 'isadmin';

// GET POST Movie
const GP_MOVIE_ID = 'id';
const GP_DELETED = 'deleted';
const GP_EMAIL = 'email';
const GP_PASSWORD = 'password';
const GP_IS_EDIT = 'isEdit';
const GP_NO_INFO = 'noInfo';

// GET POST Category
const GP_CATEGORY = 'category'; // contiendra le nom de la catégorie (dans le POST)
const GP_ADD_CATEGORY = 'add-category';
const GP_UPDATE_CATEGORY = 'update-category';
const GP_EDIT_CATEGORY = 'edit'; // contiendra l'id de la catégorie (dans le GET)
const GP_CANCEL_UPDATE = 'cancel';
const GP_ARCHIVE = 'archive';
const GP_CATEGORY_ACTION = 'action'; // contiendra l'id de l'action faite sur une catégorie afin d'afficher l'alerte correspondante

// Errors
const ERR_START_MSG = 'Erreur : ';

// Movies pictures
const PICTURES_FOLDER_PATH = 'public/picture/';

const MSG_FILL_ALL = "Merci de remplir tous les champs";
?>