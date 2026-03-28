import java.io.*;

public class SerializeDemo {
    public static void main(String[] args) {
        try {
            // Tạo object hiền hoặc ác
            // User u = new User("tu", 21);
            Evil e = new Evil("calc"); // Windows: calc, Linux/Mac: /usr/bin/gnome-calculator

            // Serialize object
            FileOutputStream fileOut = new FileOutputStream("object.ser");
            ObjectOutputStream out = new ObjectOutputStream(fileOut);
            out.writeObject(e);
            out.close();
            fileOut.close();

            System.out.println("Đã serialize -> object.ser");
        } catch (Exception e) {
            e.printStackTrace();
        }
    }
}
