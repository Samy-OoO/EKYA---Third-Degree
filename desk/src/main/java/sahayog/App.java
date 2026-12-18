package sahayog;

import com.formdev.flatlaf.FlatLightLaf;
import sahayog.db.ConnectionManager;
import sahayog.ui.Ui;

import javax.swing.BoxLayout;
import javax.swing.JFrame;
import javax.swing.JLabel;
import javax.swing.JPanel;
import javax.swing.SwingUtilities;
import java.awt.GridBagLayout;
import java.sql.SQLException;

public class App {
    public static void main(String[] args) {
        FlatLightLaf.setup();
        Ui.applyDefaults();
        SwingUtilities.invokeLater(() -> {
            JFrame frame = new JFrame("Sahayog Admin Desk");
            frame.setDefaultCloseOperation(JFrame.EXIT_ON_CLOSE);

            JPanel box = new JPanel();
            box.setLayout(new BoxLayout(box, BoxLayout.Y_AXIS));
            box.add(Ui.title("Sahayog Admin Desk"));
            box.add(databaseStatus());

            JPanel centre = new JPanel(new GridBagLayout());
            centre.add(box);
            frame.setContentPane(centre);
            frame.setSize(800, 500);
            frame.setLocationRelativeTo(null);
            frame.setVisible(true);
        });
    }

    private static JLabel databaseStatus() {
        try {
            ConnectionManager.get();
            return Ui.muted("Database connected");
        } catch (SQLException e) {
            return Ui.muted("Cannot reach the database. Is MySQL running?");
        }
    }
}
