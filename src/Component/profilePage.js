import { useState } from "react";
import profile from "../icon/deafultProf.png";
import "./css/profile.css";

function profilePage() {
  const state = useState;
  const [firstName, setFirstName] = state("");
  const [lastName, setLastName] = state("");

  return (
    <form className="card">
      <div className="photo">
        <img src={profile} style={{ width: 150, height: 150 }} />
        <br />
        <a>change photo profile</a>
      </div>
      <br />
      <div className="selfInfo">
        <label htmlFor="firstName" className="formLabel">
          First Name :{" "}
        </label>
        <input
          value={firstName}
          onChange={(e) => setFirstName(e.target.value)}
          type="input"
          className="input"
          placeholder="First Name"
        />

        <label htmlFor="lastName" className="formLabel">
          last name :{" "}
        </label>
        <input
          value={lastName}
          onChange={(e) => setLastName(e.target.value)}
          type="input"
          className="input"
          placeholder="Last Name"
        />
      </div>
    </form>
  );
}
export default profilePage;
