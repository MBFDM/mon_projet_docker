# apptuteur – Tuteurs + Affinités

## Lancement
Depuis le dossier qui contient docker-compose.yml :

    docker-compose up -d --build
    docker exec -it symfony_app bash
    cd apptuteur
    composer install
    composer require symfony/security-csrf:6.4.*

Créez apptuteur/.env.local s'il n'existe pas (identifiants du docker-compose.yml) :

    DATABASE_URL="mysql://user:password@db:3306/symfony_db?charset=utf8mb4"

Puis :

    php bin/console doctrine:migrations:migrate
    php bin/console doctrine:schema:validate
    php bin/console app:charger-profils
    php bin/console cache:clear

Application : http://localhost:8000 — phpMyAdmin : http://localhost:8081
(Nginx sert déjà le site : "symfony server:start" est inutile.)

## Routes (debug:router)

```
 -------------------- ---------- -------- ------ -------------------------- 
  Name                 Method     Scheme   Host   Path                      
 -------------------- ---------- -------- ------ -------------------------- 
  coeur_envoyer        POST       ANY      ANY    /profils/{id}/coeur       
  coeur_mes_coeurs     GET        ANY      ANY    /mes-coeurs               
  coeur_retirer        POST       ANY      ANY    /coeurs/{id}/retirer      
  etudiant_index       GET        ANY      ANY    /etudiants                
  tuteur_nouveau       GET        ANY      ANY    /tuteurs/nouveau          
  tuteur_enregistrer   POST       ANY      ANY    /tuteurs/nouveau          
  accueil              GET        ANY      ANY    /                         
  page_index           GET        ANY      ANY    /index                    
  bonjour              GET        ANY      ANY    /bonjour/{nom}            
  calcul               GET        ANY      ANY    /calcul/{n}               
  profil_index         GET        ANY      ANY    /profils                  
  profil_nouveau       GET|POST   ANY      ANY    /profils/nouveau          
  profil_show          GET        ANY      ANY    /profils/{id}             
  profil_modifier      GET|POST   ANY      ANY    /profils/{id}/modifier    
  profil_desactiver    POST       ANY      ANY    /profils/{id}/desactiver  
  profil_supprimer     POST       ANY      ANY    /profils/{id}/supprimer   
  profil_decouvrir     GET        ANY      ANY    /decouvrir                
  demo_connexion       GET        ANY      ANY    /demo/connexion           
  demo_choisir         POST       ANY      ANY    /demo/connexion/{id}      
  demo_deconnexion     POST       ANY      ANY    /demo/deconnexion         
  stats_index          GET        ANY      ANY    /statistiques             
  sujet_index          GET        ANY      ANY    /sujets                   
  tuteur_index         GET        ANY      ANY    /tuteurs                  
  tuteur_show          GET        ANY      ANY    /tuteurs/{id}             
 -------------------- ---------- -------- ------ -------------------------- 
```

## Choix
- Profil courant gardé en session (identifiant), relu en base à chaque requête.
- profilCourant() est recopiée dans ProfilController et CoeurController, comme demandé.
- Le formulaire « tuteur » (partie 6 du TP Twig) n'enregistre rien en base.

## Limites
- Le TP 1 (FormController) n'était pas fourni : les champs du formulaire tuteur ont été reconstitués, à comparer avec votre version.
- Pas d'authentification (profil simulé) ; les profils sont modifiables par tous.
- Non faits (facultatifs) : blocage, pagination de Découvrir, tri des matchs, debug-bundle.
