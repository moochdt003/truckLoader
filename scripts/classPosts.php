<?php

try{
	$pdo = new PDO('mysql:host=localhost;dbname=truckloader','root','', [
		PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
		PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
		PDO::ATTR_EMULATE_PREPARES => false
	]);
}catch(PDOException $e){
	error_log("Database connection failed: " . $e->getMessage());
	exit('Database connection error. Please try again later.');
}

/**
* 
*/
class Truck{

	public function fetch_all(){
		global $pdo;
		try {
			$query = $pdo->prepare("SELECT * FROM truck ORDER BY date DESC");
			$query->execute();
			return $query->fetchAll();
		} catch (PDOException $e) {
			error_log("Error fetching trucks: " . $e->getMessage());
			return [];
		}
	}

	public function fetch_data($truck_id){
		global $pdo;
		try {
			$query = $pdo->prepare('SELECT * FROM truck WHERE idtruck = ?');
			$query->execute([$truck_id]);
			return $query->fetch();
		} catch (PDOException $e) {
			error_log("Error fetching truck data: " . $e->getMessage());
			return false;
		}
	}

	public function postCount($user_id){
		global $pdo;
		try {
			$query = $pdo->prepare('SELECT COUNT(poster_id) AS postTruck FROM truck WHERE poster_id = ?');
			$query->execute([$user_id]);
			return $query->fetch();
		} catch (PDOException $e) {
			error_log("Error counting truck posts: " . $e->getMessage());
			return ['postTruck' => 0];
		}
	}
}
/**
* 
*/
class Trailer{

	public function fetch_all(){
		global $pdo;
		try {
			$query = $pdo->prepare("SELECT * FROM trailer ORDER BY date DESC");
			$query->execute();
			return $query->fetchAll();
		} catch (PDOException $e) {
			error_log("Error fetching trailers: " . $e->getMessage());
			return [];
		}
	}

	public function fetch_data($trailer_id){
		global $pdo;
		try {
			$query = $pdo->prepare('SELECT * FROM trailer WHERE idtrailer = ?');
			$query->execute([$trailer_id]);
			return $query->fetch();
		} catch (PDOException $e) {
			error_log("Error fetching trailer data: " . $e->getMessage());
			return false;
		}
	}

	public function postCount($user_id){
		global $pdo;
		try {
			$query = $pdo->prepare('SELECT COUNT(poster_id) AS postTrailer FROM trailer WHERE poster_id = ?');
			$query->execute([$user_id]);
			return $query->fetch();
		} catch (PDOException $e) {
			error_log("Error counting trailer posts: " . $e->getMessage());
			return ['postTrailer' => 0];
		}
	}
}

/**
* 
*/
class Load{

	public function fetch_all(){
		global $pdo;
		try {
			$query = $pdo->prepare("SELECT * FROM `load` ORDER BY date DESC");
			$query->execute();
			return $query->fetchAll();
		} catch (PDOException $e) {
			error_log("Error fetching loads: " . $e->getMessage());
			return [];
		}
	}

	public function fetch_data($load_id){
		global $pdo;
		try {
			$query = $pdo->prepare('SELECT * FROM `load` WHERE idload = ?');
			$query->execute([$load_id]);
			return $query->fetch();
		} catch (PDOException $e) {
			error_log("Error fetching load data: " . $e->getMessage());
			return false;
		}
	}

	public function postCount($user_id){
		global $pdo;
		try {
			$query = $pdo->prepare('SELECT COUNT(poster_id) AS postLoad FROM `load` WHERE poster_id = ?');
			$query->execute([$user_id]);
			return $query->fetch();
		} catch (PDOException $e) {
			error_log("Error counting load posts: " . $e->getMessage());
			return ['postLoad' => 0];
		}
	}
}

/**
* 
*/
class Poster{

	public function displayUser($poster_id){
		global $pdo;
		try {
			$query = $pdo->prepare('SELECT * FROM user WHERE id = ?');
			$query->execute([$poster_id]);
			return $query->fetch();
		} catch (PDOException $e) {
			error_log("Error fetching user data: " . $e->getMessage());
			return false;
		}
	}

	public function displayMyPost($poster_id){
		global $pdo;
		try {
			$query = $pdo->prepare("SELECT idtruck as id, title as title, date as date, 'truck' as type FROM truck WHERE poster_id = ?
								UNION 
								SELECT idtrailer as id, title as title, date as date, 'trailer' as type FROM trailer WHERE poster_id = ?
								UNION 
								SELECT idload as id, title as title, date as date, 'load' as type FROM `load` WHERE poster_id = ?
								ORDER BY date DESC");
			$query->execute([$poster_id, $poster_id, $poster_id]);
			return $query->fetchAll();
		} catch (PDOException $e) {
			error_log("Error fetching user posts: " . $e->getMessage());
			return [];
		}
	}
}


/**
* 
*/
class Members
{
	public function fetch_all(){
		global $pdo;
		try {
			$query = $pdo->prepare("SELECT id, name, company, email, phone, date FROM user WHERE isActive = 1 ORDER BY name ASC");
			$query->execute();
			return $query->fetchAll();
		} catch (PDOException $e) {
			error_log("Error fetching members: " . $e->getMessage());
			return [];
		}
	}
}


?>