import java.util.*;

public class Main {
    public static void main(String[] args) {

        Scanner sc = new Scanner(System.in);
        TemplatePatchDAO dao = new TemplatePatchDAO();

        int choix;

        do {
            System.out.println("\n--- MENU ---");
            System.out.println("1. Ajouter");
            System.out.println("2. Afficher");
            System.out.println("3. Modifier");
            System.out.println("4. Supprimer");
            System.out.println("0. Quitter");

            choix = sc.nextInt();

            switch (choix) {

                case 1:
                    sc.nextLine();
                    System.out.print("Nom: ");
                    String nom = sc.nextLine();

                    System.out.print("Prix: ");
                    double prix = sc.nextDouble();

                    sc.nextLine();
                    System.out.print("Image path: ");
                    String img = sc.nextLine();

                    System.out.print("Description: ");
                    String desc = sc.nextLine();

                    dao.add(new TemplatePatch(nom, prix, img, desc));
                    break;

                case 2:
                    List<TemplatePatch> list = dao.getAll();
                    for (TemplatePatch t : list) {
                        System.out.println(
                            t.getId() + " | " +
                            t.getNom() + " | " +
                            t.getPrix() + " | " +
                            t.getImagePath()
                        );
                    }
                    break;

                case 3:
                    System.out.print("ID à modifier: ");
                    int id = sc.nextInt();

                    sc.nextLine();
                    System.out.print("Nom: ");
                    nom = sc.nextLine();

                    System.out.print("Prix: ");
                    prix = sc.nextDouble();

                    sc.nextLine();
                    System.out.print("Image: ");
                    img = sc.nextLine();

                    System.out.print("Description: ");
                    desc = sc.nextLine();

                    dao.update(new TemplatePatch(id, nom, prix, img, desc));
                    break;

                case 4:
                    System.out.print("ID à supprimer: ");
                    int idDel = sc.nextInt();
                    dao.delete(idDel);
                    break;
            }

        } while (choix != 0);
    }
}
