import { useState } from "react";
import "./css/signIn.css";
import library from "../icon/book.png";

function logIn() {
  const state = useState;
  const [email, setEmail] = state("");
  const [password, setPassword] = state("");
  const [error, setError] = state("");

  const allFill = () => {
    return email.length > 0 && password.length > 8;
  };

  const handleSubmit = (e) => {
    e.preventDefault();
    if (!allFill()) {
      setError("Passwords and email must be fill first");
      return;
    }
    console.log("Form Submitted");
    setError("");
  };

  return (
    <form onSubmit={handleSubmit} noValidate>
      <div className="Card">
        <img
          className="library"
          src={library}
          style={{ width: 50, height: 50 }}
        />
        <h1>Welcome back</h1>
        <input
          value={email}
          onChange={(e) => setEmail(e.target.value)}
          type="email"
          className="input"
          placeholder="E-Mail"
        />
        <input
          value={password}
          onChange={(e) => setPassword(e.target.value)}
          type="password"
          className="input"
          placeholder="Password"
        />
        <small className="switch">don't have account yet</small>

        {error && <div className="error-message">{error}</div>}
        <button
          type="submit"
          style={{
            cursor: allFill() ? "pointer" : "not-allowed",
            opacity: allFill() ? 1 : 0.6,
          }}
          disabled={!allFill()}
          className="primary"
        >
          Sign In
        </button>
      </div>
    </form>
  );
}
export default logIn;
