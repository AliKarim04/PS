import java.sql.*;
import java.util.*;

public class TemplatePatchDAO {

    public void add(TemplatePatch t) {
        try {
            Connection conn = DBConnection.getConnection();
            String sql = "INSERT INTO TemplatePatch(nom, prix, imagePatch, descriptionPatch) VALUES (?, ?, ?, ?)";
            PreparedStatement ps = conn.prepareStatement(sql);

            ps.setString(1, t.getNom());
            ps.setDouble(2, t.getPrix());
            ps.setString(3, t.getImagePath());
            ps.setString(4, t.getDescription());

            ps.executeUpdate();
            System.out.println("Ajout réussi !");
        } catch (Exception e) {
            e.printStackTrace();
        }
    }

    public List<TemplatePatch> getAll() {
        List<TemplatePatch> list = new ArrayList<>();

        try {
            Connection conn = DBConnection.getConnection();
            String sql = "SELECT * FROM TemplatePatch";
            Statement st = conn.createStatement();
            ResultSet rs = st.executeQuery(sql);

            while (rs.next()) {
                TemplatePatch t = new TemplatePatch(
                    rs.getInt("idTemplate"),
                    rs.getString("nom"),
                    rs.getDouble("prix"),
                    rs.getString("imagePatch"),
                    rs.getString("descriptionPatch")
                );
                list.add(t);
            }

        } catch (Exception e) {
            e.printStackTrace();
        }

        return list;
    }

    public void update(TemplatePatch t) {
        try {
            Connection conn = DBConnection.getConnection();
            String sql = "UPDATE TemplatePatch SET nom=?, prix=?, imagePatch=?, descriptionPatch=? WHERE idTemplate=?";
            PreparedStatement ps = conn.prepareStatement(sql);

            ps.setString(1, t.getNom());
            ps.setDouble(2, t.getPrix());
            ps.setString(3, t.getImagePath());
            ps.setString(4, t.getDescription());
            ps.setInt(5, t.getId());

            ps.executeUpdate();
            System.out.println("Modifié !");
        } catch (Exception e) {
            e.printStackTrace();
        }
    }

    public void delete(int id) {
        try {
            Connection conn = DBConnection.getConnection();
            String sql = "DELETE FROM TemplatePatch WHERE idTemplate=?";
            PreparedStatement ps = conn.prepareStatement(sql);
            ps.setInt(1, id);

            ps.executeUpdate();
            System.out.println("Supprimé !");
        } catch (Exception e) {
            e.printStackTrace();
        }
    }
}
