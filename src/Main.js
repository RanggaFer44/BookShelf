import logo from "./logo.svg";
import Navbar from "./Component/navbar";
import Book from "./Component/bookContainer";
import Sign from "./Component/signIn";
import Login from "./Component/logIn";
import PP from "./Component/profilePage";
import React from "react";

function Main() {
  return (
    <div className="Main">
      <div>
        <React.Fragment>
          <Navbar />
        </React.Fragment>
      </div>
      <div>
        <React.Fragment>
          <PP />
        </React.Fragment>
      </div>
    </div>
  );
}

export default Main;
