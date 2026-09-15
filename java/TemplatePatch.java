public class TemplatePatch {
    private int id;
    private String nom;
    private double prix;
    private String imagePath;
    private String description;

    public TemplatePatch(String nom, double prix, String imagePath, String description) {
        this.nom = nom;
        this.prix = prix;
        this.imagePath = imagePath;
        this.description = description;
    }

    public TemplatePatch(int id, String nom, double prix, String imagePath, String description) {
        this.id = id;
        this.nom = nom;
        this.prix = prix;
        this.imagePath = imagePath;
        this.description = description;
    }

    // Getters
    public int getId() { return id; }
    public String getNom() { return nom; }
    public double getPrix() { return prix; }
    public String getImagePath() { return imagePath; }
    public String getDescription() { return description; }
}
