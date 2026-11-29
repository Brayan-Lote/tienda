<?php
    class DataBase{
        #  Conexión azure
        public static function connection(){
            $hostname = "infrestructura.mysql.database.azure.com";
            $port = "3306";
            $database = "db_inventory";
            $username = "usuarioroot";
            $password = "Holamundo123";
            $options = array(
                PDO::MYSQL_ATTR_SSL_CA => __DIR__ . "/../assets/_docs_/DigiCertGlobalRootG2.crt.pem"
            );

			$pdo = new PDO("mysql:host=$hostname;port=$port;dbname=$database;charset=utf8", $username, $password, $options);
                $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
			    return $pdo;
		}
	}
?>