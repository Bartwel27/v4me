
const list = [
  {
    name: "Zambia Wedding Industry",
    category: "Venue partner",
    image: "../assets/img/logo.jpeg",
    key: crypto.randomUUID()
  },
   {
    name: "Kapilale",
    category: "Love Bits",
    image: "../assets/img/sponser1.png",
    key: crypto.randomUUID()
  },
  {
    name: "Syntax-aura",
    category: "Software Developers",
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
  return(
    <>
      <div className="sponsor-track">
        {list.map((get)=>{
          return(
            <SponserCard
              spName={get.name}
              spCategory={get.category}
              spImg={get.image}
              key={get.key}
            />
          );
        })}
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