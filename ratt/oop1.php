<?php 

abstract Class Personne {
    public static int $id ;
    protected string $nom ;
    protected string $email ;
    public static int $cmpt = 0 ;

    public function __construct(string $nom , string $email){
        $this->nom = $nom ;
        $this->email = $email ;

        self::$cmpt++ ;
    }

    public function getId(){
        return self::$id ;
    }

    public function getnom(){
        return $this->nom ;
    }

    public function getemail(){
        return $this->email ;
    }

    public function setNom($nom){
         $this->nom  = $nom ;
    }
    
    public function setemail($email){
        $this->email = $email ;
    }
        
        
}
        
 class Client extends Personne {
      public Location $location ;  
        
    public function ajouterLocation(Location $location) {
            return $this->location = $location ;
    }

    public function afficherLocations(){
        return $this->location ;
    }

}

interface Paypale {
    public function calculerTotal() ;
}

class location implements Paypale {
    public static $totale = 0 ;
    public vehicule $vehicules ;

    public function ajouterVehicule( $nom , $prix ){
           $this->vehicules->nom = $nom ;
           $this->vehicules->prix = $prix ;
    }

    public function calculerTotal() {
        return self::$totale += $this->vehicules->prix ;
    }

    public function afficherLocation(){
        return $this->vehicules->nom . " : " . $this->vehicules->prix . "=> totale : " . self::$totale ;
    }




}

class vehicule {
    public string $nom ;
    public float $prix ;
    
    public function __construct(string $nom ,float $prix){
           $this->nom = $nom ;
           $this->prix = $prix ;
    }

    public function getNom(){
        return $this->nom ;
    }

    public function getprix(){
        return $this->prix ;
    }
}

