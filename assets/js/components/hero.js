function Hero({image,name,icon}){
    return(
        <>
            <div className="hero">
                <img src={`${image}`} alt={`${name}`} />
                <div className="shade"></div>
                <div className="brand"><span className="mark">{`${icon}`}</span> {`${name}`}</div>
            </div>
        </>
    );
}
