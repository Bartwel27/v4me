const list = [
  {
    name: "Zambia Wedding Industry",
    category: "Venue partner",
    image: "../assets/img/logo.jpeg",
    key: crypto.randomUUID()
  },
   {
    name: "Kazilale",
    category: "Love Bits",
    image: "../assets/img/sponser1.png",
    key: crypto.randomUUID()
  },
   {
    name: "NCLB",
    category: "Business",
    image: "../assets/img/nclb-logo.png",
    key: crypto.randomUUID()
  },
  {
    name: "Royalty ZM Limited",
    category: "royalty",
    image: "../assets/img/royalty-zambia-limited.png",
    key: crypto.randomUUID()
  },
  {
    name: "Bake Zam",
    category: "Catering & Baking",
    image: "../assets/img/bakezam.jpeg",
    key: crypto.randomUUID()
  },
  {
    name: "Zaris Hub",
    category: "Made with love",
    image: "../assets/img/zarishub.jpeg",
    key: crypto.randomUUID()
  },
  {
    name: "Pure Glow",
    category: "Luxury Makeup & hair",
    image: "../assets/img/pureglow.jpeg",
    key: crypto.randomUUID()
  },
  {
    name: "Suit City",
    category: "Suit up",
    image: "../assets/img/suit-city.png",
    key: crypto.randomUUID()
  },
  // {
  //   name: "Naneli",
  //   category: "naleli",
  //   image: "../assets/img/naleli.jpeg",
  //   key: crypto.randomUUID()
  // },
  {
    name: "GreatMinds",
    category: "Photography",
    image: "../assets/img/greatminds.jpeg",
    key: crypto.randomUUID()
  },

  {
    name: "Syntax-aura",
    category: "Software Dev new",
    image: "../assets/img/syntax-aura-logo1.jpeg",
    key: crypto.randomUUID()
  },
  {
    name: "Beecorp",
    category: "Software Developers",
    image: "../assets/img/carbon--bee.png",
    key: crypto.randomUUID()
  }
]

function SponserCard({spName,spCategory,spImg,id}){
  return(
    <>
     <div className="sponsor-card">
        <img className="sp-img" src={spImg} alt={spName} />
        <div className="sp-info">
          <div className="sp-name">{spName}</div>
          <div className="sp-tier">{spCategory}</div>
        </div>
      </div>
    </>
  );
}

function SponserTracker(){
  // the CSS marquee animation slides the track by exactly -50% and loops.
  // that only looks seamless if the list is rendered TWICE back to back -
  // rendering it once means the animation snaps back before showing the
  // back half of the sponsors. renderList() below builds one copy; we
  // call it twice with different key suffixes so React doesn't collide.
  function renderList(copyIndex){
    return list.map((get)=>{
      return(
        <SponserCard
          spName={get.name}
          spCategory={get.category}
          spImg={get.image}
          key={get.key + "-b" + copyIndex}
        />
      );
    });
  }

  return(
    <>
      <div className="sponsor-track">
        {renderList(0)}
        {renderList(1)}
      </div>
    </>
  );
}

function SponserMarquee(){
  return(
    <>
      <SponserTracker/>
    </>
  );
}

const sm = document.querySelector(".sponsor-marquee")
const smRoot = ReactDOM.createRoot(sm)
const spiner = (<SponserMarquee/>)
smRoot.render(spiner)