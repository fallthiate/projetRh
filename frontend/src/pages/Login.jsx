import { useState } from "react";
import api from "../api"; // Assurez-vous d’avoir créé api.js avec baseURL et withCredentials

export default function Login() {
  const [email, setEmail] = useState("");
  const [password, setPassword] = useState("");
  const [message, setMessage] = useState("");

  const handleSubmit = async (e) => {
    e.preventDefault();

    try {
      // 1️⃣ Récupérer le cookie CSRF
      await api.get("/sanctum/csrf-cookie");

      // 2️⃣ Envoyer la requête de login
      const response = await api.post("/login", { email, password });

      setMessage("✅ Connexion réussie !");
      console.log("User info:", response.data);
    } catch (error) {
      console.error(error);
      setMessage("❌ Erreur de connexion");
    }
  };

  return (
    <div style={{ maxWidth: "400px", margin: "50px auto" }}>
      <h2>Connexion</h2>
      <form onSubmit={handleSubmit}>
        <div>
          <label>Email :</label>
          <input
            type="email"
            value={email}
            onChange={(e) => setEmail(e.target.value)}
            required
          />
        </div>
        <div>
          <label>Mot de passe :</label>
          <input
            type="password"
            value={password}
            onChange={(e) => setPassword(e.target.value)}
            required
          />
        </div>
        <button type="submit">Se connecter</button>
      </form>
      <p>{message}</p>
    </div>
  );
}
