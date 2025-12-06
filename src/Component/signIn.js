import { useState } from "react";
import "./css/signIn.css";
import library from "../icon/book.png";

function signIn() {
  const state = useState;
  const [email, setEmail] = state("");
  const [password, setPassword] = state("");
  const [confirm, setConfirm] = state("");
  const [error, setError] = state("");
  const [confirmTouched, setConfirmTouched] = state("");

  const passwordMatch = password === confirm;

  const showPassError = confirmTouched && !passwordMatch;

  const allFill = () => {
    return (
      email.length > 0 &&
      password.length > 8 &&
      confirm.length > 8 &&
      passwordMatch
    );
  };

  const handleConfirmChange = (e) => {
    setConfirm(e.target.value);
    if (!confirmTouched) {
      setConfirmTouched(true);
    }
  };

  const handleSubmit = (e) => {
    e.preventDefault();
    if (!allFill()) {
      if (!passwordMatch) {
        setError("Passwords does not match");
      }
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
        <h1>Welcome</h1>
        <h2>Let's make your new account</h2>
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
        <input
          value={confirm}
          onChange={handleConfirmChange}
          onBlur={() => setConfirmTouched(true)}
          type="password"
          className={`input ${showPassError ? "error" : ""}`}
          placeholder="Password"
        />
        <small className="switch">Already have account</small>
        {showPassError && (
          <div className="error-message"> Password does not match</div>
        )}

        {error && <div className="error-message">{error}</div>}
        <button
          style={{ cursor: allFill() ? "pointer" : "not-allowed" }}
          disabled={!allFill}
          className="primary"
        >
          Sign In
        </button>
      </div>
    </form>
  );
}
export default signIn;
