import "./css/bookContainer.css";
import book1 from "../icon/cover.webp";
import book2 from "../icon/cover2.webp";

function bookContainer() {
  const fill = (
    <img
      src={book1}
      alt="bookCover"
      className="book-cover"
      style={{
        width: 150,
        height: 200,
        cursor: "pointer",
      }}
    />
  );
  const cover = (
    <img
      src={book2}
      alt="bookCover"
      className="book-cover"
      style={{
        width: 150,
        height: 200,
        cursor: "pointer",
      }}
    />
  );
  return (
    <div id="shelf">
      <div className="book-row">
        {cover}
        {fill}
        {fill}
        {fill}
        {fill}
        {fill}
        {fill}
        {fill}
        {fill}
        {fill}
        {fill}
        {fill}
        {fill}
        {fill}
        {fill}
        {fill}
        {fill}
        {fill}
        {fill}
        {fill}
        {fill}
        {fill}
        {fill}
        <a>more</a>
      </div>
      <div className="book-row">{fill}</div>
      <div className="book-row">
        {fill}
        {fill}
        {fill}
        {fill}
        {fill}
        {fill}
        {fill}
      </div>
      <div className="book-row">
        {fill}
        {fill}
        {fill}
        {fill}
        {fill}
        {fill}
        {fill}
      </div>
    </div>
  );
}

export default bookContainer;
