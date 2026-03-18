PROGRAM HttpResponse(INPUT, OUTPUT);
USES
  DOS;
VAR
  QS: STRING;
  Position: INTEGER;
BEGIN
  WRITELN('Content-Type: text/plain');
  WRITELN;
  QS := GetEnv('QUERY_STRING');
  Position := Pos('lanterns=', QS);
  IF Position > 0
  THEN
    BEGIN
      Delete(QS, 1, Position + 8);
      IF QS[1] = '1'
      THEN
        WRITELN('The British are coming by land');
      IF QS[1] = '2'
      THEN
        WRITELN('The British are coming by sea');
      IF (QS[1] <> '1') AND (QS[1] <> '2')
      THEN
        WRITELN('unknown parameter lanterns')
    END
  ELSE
    WRITELN('There is no parameter lanterns at the input')
END.