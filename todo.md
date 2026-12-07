# PROJET CLINIQUE VETO (FLIGHT PHP)
## base de donnees & tables (en sqlite3)
_table obligatoire: User, Customer, Category, Product, Order, OrderLine
role:id,libelle
user:id,nom,email,mdp,id_role(fk)
customer:id,nom,num,addresse
race:id,libelle
type_animal:id,libelle,id_race(fk)
animal:id,nom,date_de_naissance,poids,id_typeanimal(fk)
animal_customer:id,id_animal(fk),id_customer(fk)
category:id,libelle
product:id,libelle,id_category(fk),prix_unit,description
order(panier):id,date_commande,status (en attente),id_customer(fk)
orderline(panier_achat):id,id_order(fk),id_produit,quantite,prix_unit,sous_total

