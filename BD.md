FFQ1

 SAE3_Q1B

Trigger :
DELIMITER $$
CREATE OR REPLACE TRIGGER tr_bef_ins_Inclusion
BEFORE INSERT ON reponse
FOR EACH ROW
BEGIN
DECLARE v_Existe INT DEFAULT 0;
SELECT COUNT(*) INTO v_Existe
FROM proposition p
JOIN section s ON s.idQuestion = p.idQuestion
WHERE p.idProposition = NEW.idProposition
AND s.idSection = NEW.idSection;
IF v_Existe = 0 THEN
SIGNAL SQLSTATE '45000'
SET MESSAGE_TEXT = 'Une réponse ne peut être ajoutée qu'à une section dont la question est la même que celle de la proposition.';
END IF;
END$$
DELIMITER ;