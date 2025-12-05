<?xml version="1.0" encoding="UTF-8"?>
<xsl:stylesheet version="1.0"
    xmlns:xsl="http://www.w3.org/1999/XSL/Transform">

  <xsl:template match="/">
    <html>
      <head>
        <title>Names Table</title>
        <style>
          table {border-collapse: collapse; width: 50%;}
          th, td {border: 1px solid black; padding: 5px; text-align: left;}
        </style>
      </head>
      <body>
        <h2>Names List</h2>
        <table>
          <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Gender</th>
            <th>Native</th>
            <th>Foreign</th>
          </tr>
          <xsl:for-each select="dim1/dim2/dim3">
            <tr>
              <td><xsl:value-of select="@id"/></td>
              <td><xsl:value-of select="name"/></td>
              <td><xsl:value-of select="gender"/></td>
              <td><xsl:value-of select="native"/></td>
              <td><xsl:value-of select="foreign"/></td>
            </tr>
          </xsl:for-each>
        </table>
      </body>
    </html>
  </xsl:template>

</xsl:stylesheet>
