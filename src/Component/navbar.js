import { Dropdown } from "bootstrap";
import img from "../icon/deafultProf.png";
import close from "../icon/x.png";
import { useRef, useState } from "react";
import "../Component/css/navbar.css";

function Navbar() {
  const [open, setOpen] = useState(false);
  const dropdown = useRef(null);

  const toggleDropdown = () => {
    setOpen(!open);
  };

  return (
    <header>
      <div id="navigate">
        <a href="/#">
          <h2>BookShelf</h2>
        </a>
        <span className="navMenu">
          <a href="/#">Home</a>
          <a href="/#">About Us</a>
          <a href="/#">New Comers</a>
        </span>
        <div ref={dropdown} id="dropdown">
          <button onClick={toggleDropdown}>
            <img
              src={img}
              alt="Profile"
              style={{
                width: 50,
                height: 50,
                cursor: "pointer",
                borderRadius: "50%",
                border: "2px solid #007bff",
              }}
            />
          </button>
        </div>
        {open && (
          <div className="dropdownMenu">
            <button>Log In</button>
            <button>Sign Up</button>
          </div>
        )}
      </div>
    </header>
  );
}

export default Navbar;
