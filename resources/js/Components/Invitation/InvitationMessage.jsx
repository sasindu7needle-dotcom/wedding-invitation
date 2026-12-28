import { useState } from "react";
import Reveal from "./Reveal";
import AnimatedDivider from "./AnimatedDivider";

/**
 * Arched couple photo; hidden entirely if the image is missing.
 */
function CouplePhoto({ src, alt }) {
    const [missing, setMissing] = useState(!src);

    if (missing) {
        return null;
    }

    return (
        <figure className="couple-photo">
            <div className="couple-photo-frame">
                <img
                    src={src}
                    alt={alt}
                    decoding="async"
                    onError={() => setMissing(true)}
                />
            </div>
        </figure>
    );
}

function CouplePerson({ person }) {
    const isBride = person.role === "bride";

    return (
        <div className="couple-person">
            <p className="eyebrow">{isBride ? "The bride" : "The groom"}</p>
            <p className="couple-person-name">{person.full_name}</p>
            <p className="couple-person-parents">
                {isBride ? "daughter" : "son"} of {person.parents_title}
            </p>
        </div>
    );
}

export default function InvitationMessage({ wedding, guest, sectionRef }) {
    return (
        <section
            ref={sectionRef}
            tabIndex={-1}
            className="invitation-message section-pad"
            id="invitation-message"
        >
            <div className="invitation-layout">
                <Reveal>
                    <CouplePhoto
                        src={wedding.couple_photo}
                        alt={`${wedding.couple[0].name} and ${wedding.couple[1].name} holding hands`}
                    />
                </Reveal>
                <div className="invitation-content">
                    <Reveal delay={0.1}>
                        <p className="eyebrow invitation-title">
                            The invitation
                        </p>
                        <div className="couple-introduction">
                            <CouplePerson person={wedding.couple[0]} />
                            <span className="ampersand" aria-hidden="true">
                                &
                            </span>
                            <CouplePerson person={wedding.couple[1]} />
                        </div>
                    </Reveal>
                    <AnimatedDivider />
                    <Reveal delay={0.2}>
                        <p className="body-copy">
                            We joyfully request the honour of the presence of
                        </p>
                        <p className="invited-guest">{guest.name}</p>
                        <p className="signature">as we celebrate our wedding</p>
                    </Reveal>
                </div>
            </div>
        </section>
    );
}
